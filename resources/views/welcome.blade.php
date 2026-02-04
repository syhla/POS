<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Landing Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.9.6/lottie.min.js"></script>
    <style>
        /* Background gradien merah, oranye, dan kuning dengan gradasi animasi */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .bg-animated {
            background: linear-gradient(-45deg, #591927, #BF8B41, #ff5733, #ffcc00); /* Warna merah, oranye, kuning */
            background-size: 400% 400%;
            animation: gradientMove 10s ease infinite;
        }

        /* Menambahkan backdrop blur untuk memberi kesan elegan */
        .backdrop {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="h-screen flex justify-center items-center bg-animated text-white">
    <div class="text-center p-10 bg-white/30 backdrop rounded-2xl shadow-xl max-w-lg space-y-6">
        <h1 class="text-4xl font-extrabold text-white">
            Selamat Datang di Sistem POS
        </h1>
        <p class="text-lg mt-2 text-white">
            <span id="typed" class="text-white"></span>
        </p>
        <div id="lottie" class="w-40 h-40 mx-auto mt-5"></div>
        <button onclick="window.location.href='{{ route('login') }}'" class="mt-5 px-8 py-3 bg-gradient-to-r from-red-500 to-orange-500 hover:from-orange-500 hover:to-red-500 transition-all rounded-full text-lg font-semibold shadow-md focus:outline-none transform hover:scale-105">
            Mulai Sekarang
        </button>
            </div>

    <script>
        // Efek ketikan
        new Typed("#typed", {
            strings: ["Kelola Penjualan Tanpa Repot", "Transaksi Kasir Jadi Lebih Cepat", "Bantu Bisnis Anda Lebih Maju!"],
            typeSpeed: 70,  // Kecepatan pengetikan
            backSpeed: 40,  // Kecepatan penghapusan teks
            backDelay: 1000, // Jeda sebelum mulai menghapus
            loop: true, // Mengulang efek
            showCursor: true,  // Menampilkan cursor
            cursorChar: "|",  // Karakter cursor
        });

        // Lottie animation
        lottie.loadAnimation({
            container: document.getElementById("lottie"),
            renderer: "svg",
            loop: true,
            autoplay: true,
            path: "https://assets5.lottiefiles.com/packages/lf20_3rwasyjy.json"
        });
    </script>
</body>
</html>
