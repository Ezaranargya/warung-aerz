<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Warung Aerz</title>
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
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #000000;
            margin: 0;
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
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders.index') }}">Kelola Pesanan</a>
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
            <a href="{{ route('orders.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h1 class="page-title">
                <i class="fas fa-file-invoice"></i> Detail Pesanan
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

        <div class="row">
            <!-- Order Info -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0">
                            <i class="fas fa-info-circle"></i> Informasi Pesanan
                        </h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Kode Pesanan</strong></td>
                                <td>{{ $firstOrder->order_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tipe Pesanan</strong></td>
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
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>
                                    @if($firstOrder->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($firstOrder->status == 'approved')
                                        <span class="badge bg-primary">Disetujui</span>
                                    @elseif($firstOrder->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Pesan</strong></td>
                                <td>{{ $firstOrder->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($firstOrder->approved_at)
                            <tr>
                                <td><strong>Tanggal Diproses</strong></td>
                                <td>{{ $firstOrder->approved_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endif
                            @if($firstOrder->approver)
                            <tr>
                                <td><strong>Diproses Oleh</strong></td>
                                <td>{{ $firstOrder->approver->name }}</td>
                            </tr>
                            @endif
                        </table>

                        @if($firstOrder->rejection_reason)
                            <div class="alert alert-danger mt-3">
                                <strong><i class="fas fa-exclamation-triangle"></i> Alasan Penolakan:</strong><br>
                                {{ $firstOrder->rejection_reason }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h6 class="m-0">
                            <i class="fas fa-user"></i> Data Pelanggan
                        </h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Nama</strong></td>
                                <td>{{ $firstOrder->customer_name }}</td>
                            </tr>
                            @if($firstOrder->customer_phone)
                            <tr>
                                <td><strong>No. HP</strong></td>
                                <td>{{ $firstOrder->customer_phone }}</td>
                            </tr>
                            @endif
                            @if($firstOrder->customer_email)
                            <tr>
                                <td><strong>Email</strong></td>
                                <td>{{ $firstOrder->customer_email }}</td>
                            </tr>
                            @endif
                            @if($firstOrder->customer_address)
                            <tr>
                                <td><strong>Alamat</strong></td>
                                <td>{{ $firstOrder->customer_address }}</td>
                            </tr>
                            @endif
                            @if($firstOrder->notes)
                            <tr>
                                <td><strong>Catatan</strong></td>
                                <td>{{ $firstOrder->notes }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h6 class="m-0">
                            <i class="fas fa-calculator"></i> Ringkasan
                        </h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Total Item</strong></td>
                                <td class="text-end">{{ $totalQuantity }} pcs</td>
                            </tr>
                            <tr>
                                <td><strong>Subtotal</strong></td>
                                <td class="text-end">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5><strong>Total Pembayaran</strong></h5>
                            <h5 class="text-primary"><strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong></h5>
                        </div>

                        <hr>

                        <!-- Action Buttons -->
                        @if($firstOrder->status == 'pending')
                            <form action="{{ route('orders.approve', $firstOrder->order_code) }}" 
                                  method="POST" 
                                  class="mb-2"
                                  onsubmit="return confirm('Setujui pesanan ini?')">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-check"></i> Setujui Pesanan
                                </button>
                            </form>

                            <button type="button" 
                                    class="btn btn-danger w-100" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#rejectModal">
                                <i class="fas fa-times"></i> Tolak Pesanan
                            </button>
                        @endif

                        @if($firstOrder->status == 'approved')
                            <form action="{{ route('orders.complete', $firstOrder->order_code) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Tandai pesanan sebagai selesai?')">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-check-double"></i> Tandai Selesai
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0">
                    <i class="fas fa-box"></i> Detail Produk
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Produk</th>
                                <th width="15%">Harga Satuan</th>
                                <th width="10%">Jumlah</th>
                                <th width="15%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $order->product->name }}</strong><br>
                                    <small class="text-muted">{{ $order->product->category->name }}</small>
                                </td>
                                <td>Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                                <td>{{ $order->quantity }} pcs</td>
                                <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong>{{ $totalQuantity }} pcs</strong></td>
                                <td><strong>Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('orders.reject', $firstOrder->order_code) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan *</label>
                            <textarea name="rejection_reason" 
                                      class="form-control" 
                                      rows="4" 
                                      required
                                      placeholder="Masukkan alasan penolakan pesanan..."></textarea>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>