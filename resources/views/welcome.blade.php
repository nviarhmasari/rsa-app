<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Program Kriptografi RSA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">🛡️ Program Enkripsi RSA</h1>
        
        <form action="#" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Pesan Teks:</label>
                <textarea name="pesan" class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3" placeholder="Ketik pesan yang ingin di-enkripsi..."></textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700">
                    Enkripsi Sekarang
                </button>
            </div>
        </form>

        <hr class="my-8">

        <div class="bg-gray-50 p-4 rounded-lg border border-dashed border-gray-300">
            <h2 class="font-bold text-gray-600 mb-2">Hasil Enkripsi:</h2>
            <p class="text-gray-400 italic">Hasil akan muncul di sini setelah kamu klik tombol...</p>
        </div>
    </div>
</body>
</html>