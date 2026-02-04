<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Admin - Warung Aerz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FAFAFA !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Navigation */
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

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 3rem 2rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        .page-title {
            margin-bottom: 2rem;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.6rem 1.2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            transition: opacity 0.3s;
        }

        .back-button:hover {
            opacity: 0.9;
        }

        .back-button i {
            font-size: 1rem;
        }

        .page-title h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
        }

        .page-title p {
            color: #666666;
            font-size: 0.95rem;
        }

        /* Table Container */
        .table-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 3rem;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #0F52BA;
        }

        thead th {
            color: #FFFFFF;
            padding: 1rem;
            text-align: center;
            font-weight: 600;
            font-size: 0.95rem;
        }

        tbody tr {
            border-bottom: 1px solid #E0E0E0;
            transition: background-color 0.2s;
        }

        tbody tr:hover {
            background-color: #F5F5F5;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody td {
            padding: 1rem;
            color: #000000;
            font-size: 0.9rem;
            text-align: center;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .btn-edit {
            background-color: #1AFF00;
            color: #FFFFFF;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: 4px;
            font-weight: 500;
            font-size: 0.85rem;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .btn-edit:hover {
            opacity: 0.9;
        }

        .btn-delete {
            background-color: #FF0000;
            color: #FFFFFF;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: 4px;
            font-weight: 500;
            font-size: 0.85rem;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .btn-delete:hover {
            opacity: 0.9;
        }

        /* Footer */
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
            line-height: 1.4;
            color: #FFFFFF;
            opacity: 0.95;
            margin: 0;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.25rem;
        }

        .footer-section ul li a {
            color: #FFFFFF;
            text-decoration: none;
            opacity: 0.95;
            transition: opacity 0.3s;
            font-size: 0.8rem;
        }

        .footer-section ul li a:hover {
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-nav {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-menu {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .main-content {
                padding: 2rem 1rem;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Header Navigation -->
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

    <!-- Main Content -->
    <main class="main-content">
        <!-- Back Button -->
        <a href="{{ route('dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <div class="page-title">
            <h1>Selamat Datang Di Warung Aerz</h1>
            <p>Silahkan untuk melihat barang yang tersedia di warung ini</p>
        </div>

        <!-- Add User Button -->
        <div style="margin-bottom: 1.5rem;">
            <a href="{{ route('users.create') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; background-color: #1AFF00; color: #FFFFFF; padding: 0.6rem 1.5rem; border-radius: 5px; text-decoration: none; font-weight: 500; font-size: 0.9rem; transition: opacity 0.3s;">
                <i class="fas fa-plus"></i>
                Tambah Akun
            </a>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users ?? [] as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->plain_password ?? '••••••••' }}</td>
                        <td>{{ ucfirst($user->role ?? 'Admin') }}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="editUser({{ $user->id ?? 1 }})">Edit</button>
                                <button class="btn-delete" onclick="deleteUser({{ $user->id ?? 1 }})">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <!-- Sample Data jika belum ada data dari database -->
                    <tr>
                        <td>Ytta</td>
                        <td>ytta@gmail.com</td>
                        <td>password</td>
                        <td>Admin</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="editUser(1)">Edit</button>
                                <button class="btn-delete" onclick="deleteUser(1)">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <!-- Warung Aerz Info -->
            <div class="footer-section">
                <h3>Warung Aerz</h3>
                <p>Tempat pembelanjaan dengan harga yang ramah di kantong</p>
            </div>

            <!-- Navigation -->
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('dashboard') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                </ul>
            </div>

            <!-- Hubungi Kami -->
            <div class="footer-section">
                <h3>Alamat Kami</h3>
                <p>Jl.Citarip barat Kec.Bojongkolor</p>
            </div>
        </div>
    </footer>

    <script>
        // Show success message if exists
        @if(session('success'))
            Swal.fire({
                html: `
                    <div style="padding: 1rem 0;">
                        <h2 style="font-size: 1.25rem; font-weight: 600; color: #000000; margin-bottom: 1.5rem;">
                            Kamu berhasil {{ session("action") == "delete" ? "menghapus" : "menambahkan" }} data
                        </h2>
                        <div style="display: flex; justify-content: center; margin-bottom: 1rem;">
                            <div style="width: 80px; height: 80px; background-color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-check" style="font-size: 3rem; color: #FFFFFF;"></i>
                            </div>
                        </div>
                    </div>
                `,
                showConfirmButton: true,
                confirmButtonText: 'Lanjut',
                confirmButtonColor: '#0F52BA',
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'swal-custom-button'
                }
            });
        @endif

        // Show error message if exists
        @if(session('error'))
            Swal.fire({
                title: '{{ session("error") }}',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF0000'
            });
        @endif

        function editUser(userId) {
            window.location.href = `/users/${userId}/edit`;
        }

        function deleteUser(userId) {
            Swal.fire({
                html: `
                    <div style="padding: 1rem 0;">
                        <h2 style="font-size: 1.25rem; font-weight: 600; color: #000000; margin-bottom: 0.5rem;">
                            Apakah Anda yakin?
                        </h2>
                        <p style="font-size: 0.95rem; color: #666666; margin-bottom: 1.5rem;">
                            Data yang dihapus tidak dapat dikembalikan!
                        </p>
                        <div style="display: flex; justify-content: center; margin-bottom: 1rem;">
                            <div style="width: 80px; height: 80px; background-color: #FFA500; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-exclamation" style="font-size: 3rem; color: #FFFFFF;"></i>
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#FF0000',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'swal-custom-button',
                    cancelButton: 'swal-custom-cancel'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit delete form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/users/${userId}`;
                    
                    const csrfToken = document.querySelector('meta[name="csrf-token"]');
                    if (csrfToken) {
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken.content;
                        form.appendChild(csrfInput);
                    }
                    
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
</body>
</html>