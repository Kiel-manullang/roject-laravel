<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Auth') - Makan Yuk</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delay': 'float 6s ease-in-out 2s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .auth-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #0ea5e9 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .input-field {
            transition: all 0.3s ease;
        }
        .input-field:focus {
            transform: translateY(-1px);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .floating-icon {
            animation: float 6s ease-in-out infinite;
        }
        .floating-icon:nth-child(2) { animation-delay: 1s; }
        .floating-icon:nth-child(3) { animation-delay: 2s; }
        .floating-icon:nth-child(4) { animation-delay: 3s; }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
    </style>

    @stack('styles')
</head>

<body class="auth-bg">
    <div class="min-h-screen flex">

        <!-- Left Side - Decorative -->
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center items-center p-12 relative overflow-hidden">
            <!-- Background decoration -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute top-20 left-20 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 right-20 w-80 h-80 bg-blue-300/10 rounded-full blur-3xl"></div>
            </div>

            <!-- Floating Food Icons -->
            <div class="absolute top-1/4 left-16 floating-icon text-5xl opacity-30">🍜</div>
            <div class="absolute top-1/3 right-24 floating-icon text-4xl opacity-20">🍕</div>
            <div class="absolute bottom-1/3 left-24 floating-icon text-4xl opacity-25">🍔</div>
            <div class="absolute bottom-1/4 right-16 floating-icon text-5xl opacity-20">🥤</div>

            <!-- Main Content -->
            <div class="relative text-center z-10">
                <div class="w-24 h-24 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                    <span class="text-5xl">🍽️</span>
                </div>
                <h1 class="text-5xl font-bold text-white mb-3">
                    <span class="text-yellow-400">Makan</span> Yuk!
                </h1>
                <p class="text-blue-200 text-xl mb-2">Restoran Horas</p>
                <p class="text-blue-300 text-sm max-w-xs mx-auto leading-relaxed">
                    Pesan makanan & minuman favoritmu dengan mudah, kapan saja dan di mana saja!
                </p>

                <!-- Features -->
                <div class="mt-10 grid grid-cols-1 gap-4 max-w-sm mx-auto">
                    <div class="flex items-center gap-3 text-white bg-white/10 rounded-xl px-4 py-3">
                        <i class="fas fa-bolt text-yellow-400 text-lg"></i>
                        <span class="text-sm">Pesan dalam hitungan detik</span>
                    </div>
                    <div class="flex items-center gap-3 text-white bg-white/10 rounded-xl px-4 py-3">
                        <i class="fas fa-shield text-green-400 text-lg"></i>
                        <span class="text-sm">Pembayaran aman dengan Midtrans</span>
                    </div>
                    <div class="flex items-center gap-3 text-white bg-white/10 rounded-xl px-4 py-3">
                        <i class="fas fa-route text-blue-300 text-lg"></i>
                        <span class="text-sm">Lacak pesanan secara real-time</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12">
            <div class="glass-card rounded-3xl shadow-2xl w-full max-w-md p-8">

                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-6">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <span class="text-3xl">🍽️</span>
                    </div>
                    <h2 class="text-xl font-bold text-blue-900">
                        <span class="text-blue-600">Makan</span> Yuk! - Restoran Horas
                    </h2>
                </div>

                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>