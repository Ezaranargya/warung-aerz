<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Warung Aerz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #E8E8E8;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header-nav {
            background-color: #0F52BA;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .logo {
            color: #FFFFFF;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-menu a {
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .nav-menu a:hover {
            opacity: 0.8;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        /* PERBAIKAN: Page Header dengan tombol Kembali di kiri */
        .page-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .back-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(15, 82, 186, 0.3);
            white-space: nowrap;
        }

        .back-button:hover {
            background-color: #0D47A1;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 82, 186, 0.4);
            color: #FFFFFF;
            text-decoration: none;
        }

        .back-button i {
            font-size: 1rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #000000;
            margin: 0;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #0F52BA 0%, #1E88E5 100%);
            color: #FFFFFF;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(15, 82, 186, 0.2);
        }

        .stat-label {
            font-size: 0.85rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
        }

        .filter-section {
            background-color: #FFFFFF;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .filter-row {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex: 1;
            min-width: 200px;
        }

        .filter-label {
            font-weight: 600;
            color: #000000;
            font-size: 0.9rem;
        }

        .filter-select {
            padding: 0.75rem 1rem;
            border: 2px solid #E0E0E0;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            background-color: #FFFFFF;
            transition: border-color 0.3s;
        }

        .filter-select:focus {
            outline: none;
            border-color: #0F52BA;
        }

        .filter-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            align-self: flex-end;
        }

        .filter-button:hover {
            background-color: #0D47A1;
        }

        .transactions-list {
            display: grid;
            gap: 1.5rem;
        }

        .transaction-card {
            background-color: #FFFFFF;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .transaction-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .card-header {
            background: linear-gradient(135deg, #0F52BA 0%, #1E88E5 100%);
            color: #FFFFFF;
            padding: 1.25rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .transaction-code {
            font-size: 1.1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .transaction-date {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .user-info-badge {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 0.9rem;
            border-radius: 6px;
            font-size: 0.85rem;
            display: inline-flex;
            flex-direction: column;
            gap: 0.3rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            line-height: 1.3;
        }

        .user-info-badge i {
            font-size: 0.9rem;
        }

        .badge-type {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            display: inline-block;
            font-weight: 700;
            margin-top: 0.2rem;
        }

        .badge-online {
            background-color: #17A2B8;
        }

        .badge-offline {
            background-color: #28A745;
        }

        .badge-internal {
            background-color: #6C757D;
        }

        .card-body {
            padding: 1.5rem;
        }

        .items-section {
            margin-bottom: 1.5rem;
        }

        .section-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #666666;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 1rem;
        }

        .item-card {
            background-color: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            padding: 1rem;
            text-align: center;
            transition: transform 0.2s;
        }

        .item-card:hover {
            transform: scale(1.02);
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin: 0 auto 0.5rem;
        }

        .item-image-placeholder {
            font-size: 2.5rem;
            color: #D0D0D0;
            margin-bottom: 0.5rem;
        }

        .item-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.35rem;
            line-height: 1.2;
        }

        .item-quantity {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-block;
            margin-bottom: 0.35rem;
        }

        .item-price {
            font-size: 0.8rem;
            color: #666666;
        }

        /* Customer Info Section - BARU */
        .customer-info-section {
            background-color: #F9FAFB;
            padding: 1rem 1.25rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #0F52BA;
        }

        .customer-info-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #000000;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .customer-info-row {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .customer-info-label {
            color: #666666;
            min-width: 80px;
        }

        .customer-info-value {
            color: #000000;
            font-weight: 600;
        }

        .summary-section {
            background-color: #FFFFFF;
            padding: 1.25rem;
            border-radius: 6px;
            border: 1px solid #E5E7EB;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
        }

        .summary-row:not(:last-child) {
            border-bottom: 1px solid #E5E7EB;
        }

        .summary-label {
            font-size: 0.9rem;
            color: #666666;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .summary-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: #000000;
        }

        .discount-row {
            background-color: #FFF3CD;
            padding: 0.75rem;
            border-radius: 4px;
            margin: 0.5rem 0;
        }

        .discount-row .summary-label {
            color: #856404;
            font-weight: 600;
        }

        .discount-row .summary-value {
            color: #D97706;
            font-weight: 700;
        }

        .discount-badge {
            background: linear-gradient(135deg, #FF6B6B 0%, #EE5A6F 100%);
            color: #FFFFFF;
            padding: 0.25rem 0.6rem;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-block;
        }

        .total-row {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.75rem;
            border-radius: 4px;
            margin-top: 0.5rem;
        }

        .total-row .summary-label,
        .total-row .summary-value {
            color: #FFFFFF;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .card-actions {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid #E5E7EB;
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .btn-delete {
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
            color: #FFFFFF;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background-color: #FFFFFF;
            border-radius: 8px;
        }

        .empty-state i {
            font-size: 5rem;
            color: #D0D0D0;
            margin-bottom: 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: #666666;
            margin-bottom: 0.75rem;
        }

        .empty-state p {
            color: #999999;
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .btn-primary {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.85rem 2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s;
        }

        .modal.active {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #FFFFFF;
            padding: 2rem;
            border-radius: 12px;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: slideUp 0.3s;
        }

        .modal-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .modal-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 1.5rem;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #000000;
        }

        .modal-body {
            margin-bottom: 1.5rem;
            color: #666666;
            line-height: 1.6;
        }

        .modal-transaction-info {
            background-color: #F9FAFB;
            padding: 1rem;
            border-radius: 6px;
            margin: 1rem 0;
            border-left: 4px solid #DC2626;
        }

        .modal-transaction-info strong {
            color: #000000;
        }

        .modal-footer {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        .btn-cancel {
            background-color: #E5E7EB;
            color: #374151;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            background-color: #D1D5DB;
        }

        .btn-confirm-delete {
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
            color: #FFFFFF;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-confirm-delete:hover {
            background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .footer {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 1.5rem 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 4rem;
        }

        .footer-section h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .footer-section p {
            font-size: 0.8rem;
            opacity: 0.95;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li a {
            color: #FFFFFF;
            text-decoration: none;
            opacity: 0.95;
            font-size: 0.8rem;
        }

        @media (max-width: 768px) {
            .items-grid {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .card-actions {
                flex-direction: column;
            }

            .btn-delete {
                width: 100%;
                justify-content: center;
            }

            .filter-row {
                flex-direction: column;
            }

            .filter-group {
                width: 100%;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .back-button {
                align-self: flex-start;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header-nav">
        <div class="logo">Warung Aerz</div>
        <nav>
            <ul class="nav-menu">
                <li><a href="{{ route('dashboard') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                            Logout
                        </a>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <!-- PERBAIKAN: Page Header dengan tombol Kembali di samping judul -->
        <div class="page-header">
            <a href="{{ route('dashboard') }}" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <h1 class="page-title">
                @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                    Kelola Riwayat Transaksi
                @else
                    Riwayat Transaksi Saya
                @endif
            </h1>
        </div>

        @php
            $totalTransactions = $transactions->total();
            $totalSpent = $transactions->sum('total_amount');
            $totalSaved = $transactions->sum('discount_amount');
        @endphp

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $totalTransactions }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Belanja</div>
                <div class="stat-value">Rp.{{ number_format($totalSpent, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Hemat</div>
                <div class="stat-value">Rp.{{ number_format($totalSaved, 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- ✅ Filter Section - Only for Admin & Super Admin --}}
        @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
        <div class="filter-section">
            <form method="GET" action="{{ route('transactions.history') }}" class="filter-row" id="filterForm">
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-user"></i> Filter berdasarkan User
                    </label>
                    <select name="user_id" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Semua User</option>
                        @foreach($users as $filterUser)
                            <option value="{{ $filterUser->id }}" {{ request('user_id') == $filterUser->id ? 'selected' : '' }}>
                                {{ $filterUser->name }} ({{ ucwords(str_replace('_', ' ', $filterUser->role)) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-calendar"></i> Filter berdasarkan Periode
                    </label>
                    <select name="period" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Semua Waktu</option>
                        <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="year" {{ request('period') == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                    </select>
                </div>

                <button type="submit" class="filter-button">
                    <i class="fas fa-filter"></i>
                    Terapkan Filter
                </button>
            </form>
        </div>
        @endif

        @if($transactions->count() > 0)
            <div class="transactions-list">
                @foreach($transactions as $transaction)
                    @php
                        $subtotal = $transaction->details->sum(function($detail) {
                            return $detail->price * $detail->quantity;
                        });
                        $totalQty = $transaction->details->sum('quantity');
                    @endphp

                    <div class="transaction-card">
                        <div class="card-header">
                            <div class="transaction-code">
                                <i class="fas fa-receipt"></i>
                                {{ $transaction->transaction_code }}
                            </div>
                            
                            {{-- ✅✅ UPDATED: User Info Badge dengan support Public Customer --}}
                            @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                            <div class="user-info-badge">
                                @if($transaction->isPublicCustomer())
                                    {{-- Transaksi dari Public Customer --}}
                                    <div style="display: flex; align-items: center; gap: 0.4rem;">
                                        <i class="fas fa-user-circle"></i>
                                        <strong>{{ $transaction->getCustomerDisplayName() }}</strong>
                                    </div>
                                    
                                    @if($transaction->customer_phone)
                                        <small style="font-size: 0.75rem; opacity: 0.95;">
                                            <i class="fas fa-phone"></i> {{ $transaction->customer_phone }}
                                        </small>
                                    @endif
                                    
                                    <span class="badge-type badge-{{ $transaction->order_type == 'online' ? 'online' : 'offline' }}">
                                        <i class="fas fa-{{ $transaction->order_type == 'online' ? 'globe' : 'store' }}"></i>
                                        {{ ucfirst($transaction->order_type ?? 'offline') }} Customer
                                    </span>
                                    
                                    @if($transaction->original_order_code)
                                        <small style="font-size: 0.7rem; opacity: 0.8;">
                                            <i class="fas fa-receipt"></i> {{ $transaction->original_order_code }}
                                        </small>
                                    @endif
                                @else
                                    {{-- Transaksi dari Authenticated User (Internal Staff) --}}
                                    <div style="display: flex; align-items: center; gap: 0.4rem;">
                                        <i class="fas fa-user"></i>
                                        <strong>{{ $transaction->user->name }}</strong>
                                    </div>
                                    
                                    <span class="badge-type badge-internal">
                                        <i class="fas fa-cash-register"></i> Internal Staff
                                    </span>
                                @endif
                            </div>
                            @endif

                            <div class="transaction-date">
                                <i class="fas fa-calendar"></i>
                                {{ $transaction->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>

                        <div class="card-body">
                            {{-- ✅ CUSTOMER INFO SECTION - BARU --}}
                            @if($transaction->customer_name || $transaction->customer_phone)
                            <div class="customer-info-section">
                                <div class="customer-info-title">
                                    <i class="fas fa-user-circle"></i>
                                    Data Pelanggan
                                </div>
                                @if($transaction->customer_name)
                                <div class="customer-info-row">
                                    <span class="customer-info-label">Nama:</span>
                                    <span class="customer-info-value">{{ $transaction->customer_name }}</span>
                                </div>
                                @endif
                                @if($transaction->customer_phone)
                                <div class="customer-info-row">
                                    <span class="customer-info-label">No. HP:</span>
                                    <span class="customer-info-value">{{ $transaction->customer_phone }}</span>
                                </div>
                                @endif
                            </div>
                            @endif

                            <div class="items-section">
                                <div class="section-label">
                                    <i class="fas fa-shopping-bag"></i>
                                    Barang yang Dibeli ({{ $transaction->details->count() }} item)
                                </div>

                                <div class="items-grid">
                                    @foreach($transaction->details as $detail)
                                        <div class="item-card">
                                            @if($detail->product->image)
                                                <img src="{{ asset('storage/' . $detail->product->image) }}" 
                                                     alt="{{ $detail->product->name }}" 
                                                     class="item-image">
                                            @else
                                                <i class="fas fa-box item-image-placeholder"></i>
                                            @endif
                                            
                                            <div class="item-name">{{ $detail->product->name }}</div>
                                            <div class="item-quantity">{{ $detail->quantity }} pcs</div>
                                            <div class="item-price">Rp.{{ number_format($detail->price, 0, ',', '.') }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="summary-section">
                                <div class="summary-row">
                                    <span class="summary-label">
                                        <i class="fas fa-box"></i>
                                        Subtotal ({{ $totalQty }} pcs):
                                    </span>
                                    <span class="summary-value">Rp.{{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>

                                @if($transaction->discount_percent > 0)
                                    <div class="summary-row discount-row">
                                        <span class="summary-label">
                                            <i class="fas fa-gift"></i>
                                            Diskon {{ $transaction->discount_percent }}%
                                            <span class="discount-badge">HEMAT!</span>
                                        </span>
                                        <span class="summary-value">
                                            - Rp.{{ number_format($transaction->discount_amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endif

                                <div class="summary-row total-row">
                                    <span class="summary-label">
                                        <i class="fas fa-money-bill-wave"></i>
                                        Total Bayar:
                                    </span>
                                    <span class="summary-value">Rp.{{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- ✅ Action Buttons - HAPUS TOMBOL PRINT --}}
                            @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                            <div class="card-actions">
                                <button class="btn-delete" onclick="confirmDelete('{{ $transaction->id }}', '{{ $transaction->transaction_code }}', '{{ $transaction->getCustomerDisplayName() }}')">
                                    <i class="fas fa-trash"></i>
                                    Hapus Transaksi
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 2rem;">
                {{ $transactions->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h3>Belum Ada Transaksi</h3>
                <p>
                    @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                        Belum ada transaksi yang tercatat dalam sistem.
                    @else
                        Yuk mulai belanja sekarang dan dapatkan diskon menarik!
                    @endif
                </p>
                @if(auth()->user()->role == 'operator')
                <a href="{{ route('categories.index') }}" class="btn-primary">
                    <i class="fas fa-store"></i>
                    Mulai Belanja
                </a>
                @endif
            </div>
        @endif
    </main>

    {{-- ✅ Modal Konfirmasi Hapus --}}
    @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2 class="modal-title">Hapus Transaksi?</h2>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus transaksi ini? Tindakan ini tidak dapat dibatalkan.</p>
                <div class="modal-transaction-info">
                    <strong>Kode Transaksi:</strong> <span id="modalTransactionCode"></span><br>
                    <strong>Customer:</strong> <span id="modalUserName"></span>
                </div>
                <p style="color: #DC2626; font-weight: 600; margin-top: 1rem;">
                    <i class="fas fa-info-circle"></i> 
                    Stok produk TIDAK akan dikembalikan setelah transaksi dihapus.
                </p>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-confirm-delete">
                        <i class="fas fa-trash"></i>
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Warung Aerz</h3>
                <p>Tempat pembelanjaan dengan harga yang ramah di kantong</p>
            </div>
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('dashboard') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Alamat kami</h3>
                <p>Jl.Citarip barat Kec.Bojongkolor kaler</p>
            </div>
        </div>
    </footer>

    @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
    <script>
        function confirmDelete(transactionId, transactionCode, customerName) {
            document.getElementById('modalTransactionCode').textContent = transactionCode;
            document.getElementById('modalUserName').textContent = customerName;
            document.getElementById('deleteForm').action = `/transactions/${transactionId}`;
            document.getElementById('deleteModal').classList.add('active');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
    @endif
</body>
</html>