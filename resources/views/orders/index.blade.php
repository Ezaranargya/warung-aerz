<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Warung Aerz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FAFAFA;
            min-height: 100vh;
        }

        .header-nav {
            background-color: #0F52BA;
            padding: 1rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .header-nav .navbar-brand {
            color: #FFFFFF;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .header-nav .nav-link {
            color: #FFFFFF !important;
            font-weight: 500;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #000000;
            margin-top: 0.5rem;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
        }

        .table {
            background-color: #FFFFFF;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        /* ✅ Style untuk badge diskon */
        .discount-badge {
            background-color: #52C41A;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            margin-left: 0.25rem;
        }

        /* Style untuk tombol kembali */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Header Navigation -->
    <nav class="header-nav navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Warung Aerz</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <a class="nav-link" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </a>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="page-header">
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h1 class="page-title">
                <i class="fas fa-shopping-cart"></i> Kelola Pesanan
            </h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0">
                    <i class="fas fa-filter"></i> Filter Pesanan
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('orders.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tipe Pesanan</label>
                        <select name="order_type" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="online" {{ request('order_type') == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="offline" {{ request('order_type') == 'offline' ? 'selected' : '' }}>Offline</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cari</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Kode pesanan, nama, atau no. HP..." 
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0">
                    <i class="fas fa-list"></i> Daftar Pesanan
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Kode Pesanan</th>
                                <th>Tipe</th>
                                <th>Pelanggan</th>
                                <th>Kontak</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $groupedOrders = $orders->groupBy('order_code');
                            @endphp
                            
                            @forelse($groupedOrders as $orderCode => $orderGroup)
                                @php
                                    $firstOrder = $orderGroup->first();
                                    $subtotal = $orderGroup->sum('total_amount');
                                    $totalItems = $orderGroup->sum('quantity');
                                    
                                    // ✅ HITUNG DISKON 5% jika >= 5 items
                                    $discount = 0;
                                    if ($totalItems >= 5) {
                                        $discount = $subtotal * 0.05;
                                    }
                                    $totalAmount = $subtotal - $discount;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $orderCode }}</strong><br>
                                        <small class="text-muted">{{ $totalItems }} item</small>
                                        @if($discount > 0)
                                            <br><span class="discount-badge"><i class="fas fa-gift"></i> Diskon 5%</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($firstOrder->order_type == 'online')
                                            <span class="badge bg-info">
                                                <i class="fas fa-globe"></i> Online
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-store"></i> Offline
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $firstOrder->customer_name }}</strong>
                                        @if($firstOrder->notes)
                                            <br><small class="text-muted"><i class="fas fa-sticky-note"></i> {{ Str::limit($firstOrder->notes, 30) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($firstOrder->customer_phone)
                                            <i class="fas fa-phone"></i> {{ $firstOrder->customer_phone }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($discount > 0)
                                            <small class="text-muted text-decoration-line-through">Rp {{ number_format($subtotal, 0, ',', '.') }}</small><br>
                                        @endif
                                        <strong class="{{ $discount > 0 ? 'text-success' : '' }}">Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($firstOrder->status == 'pending')
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
                                        @elseif($firstOrder->status == 'approved')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-check"></i> Disetujui
                                            </span>
                                        @elseif($firstOrder->status == 'rejected')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-double"></i> Selesai
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $firstOrder->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $orderCode) }}" 
                                           class="btn btn-sm btn-info" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if($firstOrder->status == 'pending')
                                            <form action="{{ route('orders.approve', $orderCode) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Setujui pesanan ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>

                                            <button type="button" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Tolak"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejectModal{{ $orderCode }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endif

                                        @if($firstOrder->status == 'approved')
                                            <form action="{{ route('orders.complete', $orderCode) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Tandai pesanan sebagai selesai?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" title="Selesai">
                                                    <i class="fas fa-check-double"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('orders.destroy', $orderCode) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectModal{{ $orderCode }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Pesanan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('orders.reject', $orderCode) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Alasan Penolakan *</label>
                                                        <textarea name="rejection_reason" 
                                                                  class="form-control" 
                                                                  rows="3" 
                                                                  required
                                                                  placeholder="Masukkan alasan penolakan..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Tolak Pesanan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <p>Belum ada pesanan</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>