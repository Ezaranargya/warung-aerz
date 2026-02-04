<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * ✅ Konstanta untuk Role
     */
    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN = 'admin';
    const ROLE_OPERATOR = 'operator';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'plain_password',
        'role',
        'is_active',
        'wallet_balance',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'wallet_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * ✅ Boot method - Auto-assign default values untuk user baru
     */
    protected static function boot()
    {
        parent::boot();

        // Event: Sebelum user dibuat (before insert to database)
        static::creating(function ($user) {
            // ✅ Set default wallet balance berdasarkan role
            if (is_null($user->wallet_balance) || $user->wallet_balance == 0) {
                if (in_array($user->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN])) {
                    $user->wallet_balance = 0; // Admin/Super Admin tidak perlu wallet
                } else {
                    $user->wallet_balance = 100000; // Operator default Rp 100.000
                }
            }

            // ✅ Set default role jika belum ada
            if (empty($user->role)) {
                $user->role = self::ROLE_OPERATOR;
            }

            // ✅ Set default is_active jika belum ada
            if (is_null($user->is_active)) {
                $user->is_active = true;
            }
        });

        // Event: Setelah user dibuat (after insert to database)
        static::created(function ($user) {
            \Log::info("New user created: {$user->name} ({$user->email}) - Role: {$user->role} - Balance: Rp " . number_format($user->wallet_balance, 0, ',', '.'));
        });
    }

    /**
     * ====================================================================
     * ✅ ROLE HELPER METHODS
     * ====================================================================
     */

    /**
     * Check if user is Super Admin
     *
     * @return bool
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Check if user is Admin
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is Operator (regular user/customer)
     *
     * @return bool
     */
    public function isOperator(): bool
    {
        return $this->role === self::ROLE_OPERATOR;
    }

    /**
     * Check if user has admin privileges (Super Admin OR Admin)
     *
     * @return bool
     */
    public function hasAdminAccess(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN]);
    }

    /**
     * Check if user has super admin privileges only
     *
     * @return bool
     */
    public function hasSuperAdminAccess(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * ====================================================================
     * ✅ ATTRIBUTE ACCESSORS
     * ====================================================================
     */

    /**
     * Get role display name
     *
     * @return string
     */
    public function getRoleNameAttribute(): string
    {
        return match($this->role) {
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_OPERATOR => 'Operator',
            default => 'Unknown'
        };
    }

    /**
     * Get role badge color for UI (Tailwind CSS classes)
     *
     * @return string
     */
    public function getRoleBadgeColorAttribute(): string
    {
        return match($this->role) {
            self::ROLE_SUPER_ADMIN => 'bg-purple-600',
            self::ROLE_ADMIN => 'bg-blue-600',
            self::ROLE_OPERATOR => 'bg-green-600',
            default => 'bg-gray-600'
        };
    }

    /**
     * Get role icon for UI (Font Awesome classes)
     *
     * @return string
     */
    public function getRoleIconAttribute(): string
    {
        return match($this->role) {
            self::ROLE_SUPER_ADMIN => 'fa-crown',
            self::ROLE_ADMIN => 'fa-user-shield',
            self::ROLE_OPERATOR => 'fa-user',
            default => 'fa-user'
        };
    }

    /**
     * ====================================================================
     * ✅ QUERY SCOPES
     * ====================================================================
     */

    /**
     * Scope: Get only Super Admins
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSuperAdmins($query)
    {
        return $query->where('role', self::ROLE_SUPER_ADMIN);
    }

    /**
     * Scope: Get only Admins
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }

    /**
     * Scope: Get only Operators
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOperators($query)
    {
        return $query->where('role', self::ROLE_OPERATOR);
    }

    /**
     * Scope: Get all staff (Super Admin + Admin)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStaff($query)
    {
        return $query->whereIn('role', [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN]);
    }

    /**
     * Scope: Get only active users
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get only inactive users
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * ====================================================================
     * ✅ RELATIONSHIPS
     * ====================================================================
     */

    /**
     * User has many transactions
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * ====================================================================
     * ✅ STATIC HELPER METHODS
     * ====================================================================
     */

    /**
     * Get all available roles
     *
     * @return array
     */
    public static function getRoles(): array
    {
        return [
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_OPERATOR => 'Operator',
        ];
    }

    /**
     * Get role options for select/dropdown
     *
     * @return array
     */
    public static function getRoleOptions(): array
    {
        return [
            ['value' => self::ROLE_SUPER_ADMIN, 'label' => 'Super Admin', 'color' => 'purple'],
            ['value' => self::ROLE_ADMIN, 'label' => 'Admin', 'color' => 'blue'],
            ['value' => self::ROLE_OPERATOR, 'label' => 'Operator', 'color' => 'green'],
        ];
    }

    /**
     * Get total users by role
     *
     * @return array
     */
    public static function getUserStatsByRole(): array
    {
        return [
            'super_admin' => self::where('role', self::ROLE_SUPER_ADMIN)->count(),
            'admin' => self::where('role', self::ROLE_ADMIN)->count(),
            'operator' => self::where('role', self::ROLE_OPERATOR)->count(),
            'total' => self::count(),
        ];
    }

    /**
     * ====================================================================
     * ✅ INSTANCE METHODS
     * ====================================================================
     */

    /**
     * Check if user can manage other users
     *
     * @return bool
     */
    public function canManageUsers(): bool
    {
        return $this->isSuperAdmin();
    }

    /**
     * Check if user can manage products
     *
     * @return bool
     */
    public function canManageProducts(): bool
    {
        return $this->hasAdminAccess();
    }

    /**
     * Check if user can manage categories
     *
     * @return bool
     */
    public function canManageCategories(): bool
    {
        return $this->hasAdminAccess();
    }

    /**
     * Check if user can view all transactions
     *
     * @return bool
     */
    public function canViewAllTransactions(): bool
    {
        return $this->hasAdminAccess();
    }

    /**
     * Check if user can make purchases
     *
     * @return bool
     */
    public function canMakePurchases(): bool
    {
        return $this->isOperator() && $this->is_active;
    }

    /**
     * Get formatted wallet balance
     *
     * @return string
     */
    public function getFormattedBalanceAttribute(): string
    {
        return 'Rp ' . number_format($this->wallet_balance, 0, ',', '.');
    }

    /**
     * Check if user has sufficient balance
     *
     * @param float $amount
     * @return bool
     */
    public function hasSufficientBalance(float $amount): bool
    {
        return $this->wallet_balance >= $amount;
    }

    /**
     * Deduct balance from wallet
     *
     * @param float $amount
     * @return bool
     */
    public function deductBalance(float $amount): bool
    {
        if (!$this->hasSufficientBalance($amount)) {
            return false;
        }

        $this->wallet_balance -= $amount;
        return $this->save();
    }

    /**
     * Add balance to wallet
     *
     * @param float $amount
     * @return bool
     */
    public function addBalance(float $amount): bool
    {
        $this->wallet_balance += $amount;
        return $this->save();
    }
     public function subtractBalance($amount)
    {
        if ($this->wallet_balance >= $amount) {
            $this->decrement('wallet_balance', $amount);
            return true;
        }
        return false;
    }
}