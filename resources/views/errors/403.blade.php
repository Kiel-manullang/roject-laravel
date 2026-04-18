<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak | Makan Yuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-900 via-red-800 to-red-700 flex items-center justify-center p-4">
    <div class="text-center text-white max-w-lg">
        <div class="text-9xl mb-6">🚫</div>
        <h1 class="text-8xl font-black text-yellow-400 mb-4">403</h1>
        <h2 class="text-3xl font-bold mb-4">Akses Ditolak!</h2>
        <p class="text-red-200 text-lg mb-10">
            Maaf, kamu tidak memiliki izin untuk mengakses halaman ini.
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ url('/') }}"
               class="flex items-center gap-2 bg-yellow-400 text-red-900 px-8 py-4 rounded-2xl
                      font-bold hover:bg-yellow-300 transition-all shadow-lg">
                <i class="fas fa-home"></i> Ke Beranda
            </a>
        </div>
    </div>
</body>
</html>