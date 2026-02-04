<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Warung Aerz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(-45deg, #0F52BA, #1E88E5, #2196F3, #42A5F5);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;

            background-color: #FAFAFA !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }
        .register-card {
            animation: depthAppear 0.7s ease-out forwards;
            transform-style: preserve-3d;
            perspective: 1000px;
            opacity: 0;
            animation-delay: 0.2s; /* Sedikit delay untuk efek bertahap */
        }

        @keyframes depthAppear {
            0% {
                opacity: 0;
                transform: translateZ(-100px) rotateY(-5deg);
            }
            100% {
                opacity: 1;
                transform: translateZ(0) rotateY(0);
            }
        }

        /* Optional: Tambahkan efek hover untuk interaksi */
        .register-card:hover {
            transform: translateY(-2px);
            transition: transform 0.3s ease;
        }
        .logo-container {
            background-color: #FFFFFF !important;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666666;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: #0F52BA;
        }

        .login-link {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.875rem;
            color: #666666;
        }

        .login-link a {
            color: #0F52BA;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .login-link a:hover {
            opacity: 0.8;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Register Card - Ukuran Fixed seperti Login -->
    <div class="register-card shadow-2xl p-6" style="background-color: #FFFFFF; width: 345px; border-radius: 8px;">
        
        <!-- Logo - Background Putih -->
        <div class="logo-container flex justify-center mb-5 p-6" style="background-color: #FFFFFF; border-radius: 8px;">
            <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Warung Aerz" style="width: 111px; height: 111px;" class="object-contain">
        </div>

        <!-- Register Title -->
        <h2 class="text-center text-lg font-bold mb-4" style="color: #000000;">Register</h2>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-3 px-3 py-2 text-xs" style="background-color: #F8D7DA; border: 1px solid #F5C6CB; color: #721C24; border-radius: 5px;">
                @foreach ($errors->all() as $error)
                    <p style="margin: 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name Input -->
            <div class="mb-3">
                <input 
                    type="text" 
                    name="name" 
                    placeholder="nama lengkap" 
                    value="{{ old('name') }}"
                    required 
                    autofocus
                    autocomplete="name"
                    style="background-color: #FFFFFF; border: 2px solid #D7D7D7; color: #000000; border-radius: 5px;"
                    class="w-full px-3 py-2 focus:outline-none transition text-sm placeholder-gray-500"
                    onfocus="this.style.borderColor='#0F52BA';"
                    onblur="this.style.borderColor='#D7D7D7';"
                >
            </div>

            <!-- Email Input -->
            <div class="mb-3">
                <input 
                    type="email" 
                    name="email" 
                    placeholder="email" 
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    style="background-color: #FFFFFF; border: 2px solid #D7D7D7; color: #000000; border-radius: 5px;"
                    class="w-full px-3 py-2 focus:outline-none transition text-sm placeholder-gray-500"
                    onfocus="this.style.borderColor='#0F52BA';"
                    onblur="this.style.borderColor='#D7D7D7';"
                >
            </div>

            <!-- Password Input -->
            <div class="mb-3 password-wrapper">
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    placeholder="password" 
                    required
                    autocomplete="new-password"
                    style="background-color: #FFFFFF; border: 2px solid #D7D7D7; color: #000000; border-radius: 5px; padding-right: 40px;"
                    class="w-full px-3 py-2 focus:outline-none transition text-sm placeholder-gray-500"
                    onfocus="this.style.borderColor='#0F52BA';"
                    onblur="this.style.borderColor='#D7D7D7';"
                >
                <i class="fas fa-eye toggle-password" id="togglePassword"></i>
            </div>

            <!-- Password Confirmation Input -->
            <div class="mb-4 password-wrapper">
                <input 
                    type="password" 
                    id="password_confirmation"
                    name="password_confirmation" 
                    placeholder="konfirmasi password" 
                    required
                    autocomplete="new-password"
                    style="background-color: #FFFFFF; border: 2px solid #D7D7D7; color: #000000; border-radius: 5px; padding-right: 40px;"
                    class="w-full px-3 py-2 focus:outline-none transition text-sm placeholder-gray-500"
                    onfocus="this.style.borderColor='#0F52BA';"
                    onblur="this.style.borderColor='#D7D7D7';"
                >
                <i class="fas fa-eye toggle-password" id="togglePasswordConfirm"></i>
            </div>

            <!-- Register Button -->
            <button 
                type="submit"
                class="w-full text-white font-semibold py-2 transition duration-200 text-sm"
                style="background-color: #0F52BA; border-radius: 5px;"
                onmouseover="this.style.opacity='0.9';"
                onmouseout="this.style.opacity='1';"
            >
                Register
            </button>

            <!-- Login Link -->
            <div class="login-link">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </form>

    </div>

    <script>
        // Toggle Password Visibility for Password field
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Toggle Password Visibility for Password Confirmation field
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirmInput = document.getElementById('password_confirmation');

        togglePasswordConfirm.addEventListener('click', function() {
            const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>