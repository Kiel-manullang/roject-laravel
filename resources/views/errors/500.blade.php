<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error | Makan Yuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 flex items-center justify-center p-4">
    <div class="text-center text-white max-w-lg">
        <div class="text-9xl mb-6">⚙️</div>
        <h1 class="text-8xl font-black text-yellow-400 mb-4">500</h1>
        <h2 class="text-3xl font-bold mb-4">Server Bermasalah!</h2>
        <p class="text-gray-300 text-lg mb-10">
            Dapur kami sedang ada gangguan teknis. Tim kami sedang memperbaikinya!
        </p>
        <a href="{{ url('/') }}"
           class="flex items-center gap-2 bg-yellow-400 text-gray-900 px-8 py-4 rounded-2xl
                  font-bold hover:bg-yellow-300 transition-all shadow-lg mx-auto w-fit">
            <i class="fas fa-home"></i> Ke Beranda
        </a>
    </div>
</body>
</html>