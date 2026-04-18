<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Makan Yuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .float { animation: float 4s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-20px)} }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 flex items-center justify-center p-4">
    <div class="text-center text-white max-w-lg">
        <div class="text-9xl float mb-6">🍽️</div>
        <h1 class="text-8xl font-black text-yellow-400 mb-4">404</h1>
        <h2 class="text-3xl font-bold mb-4">Menu Tidak Ditemukan!</h2>
        <p class="text-blue-200 text-lg mb-10">
            Wah, sepertinya menu yang kamu cari sudah habis atau tidak ada.<br>
            Yuk coba menu lainnya!
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ url('/') }}"
               class="flex items-center gap-2 bg-yellow-400 text-blue-900 px-8 py-4 rounded-2xl
                      font-bold hover:bg-yellow-300 transition-all shadow-lg hover:-translate-y-1">
                <i class="fas fa-home"></i> Ke Beranda
            </a>
            <a href="{{ url('/menu') }}"
               class="flex items-center gap-2 border-2 border-white/50 text-white px-8 py-4
                      rounded-2xl font-bold hover:bg-white hover:text-blue-700 transition-all">
                <i class="fas fa-utensils"></i> Lihat Menu
            </a>
        </div>
        <p class="mt-8 text-blue-300 text-sm">
            <i class="fas fa-arrow-left mr-1"></i>
            <a href="javascript:history.back()" class="hover:text-white transition-colors">
                Kembali ke halaman sebelumnya
            </a>
        </p>
    </div>
</body>
</html>