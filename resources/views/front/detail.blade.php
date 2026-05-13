<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Buku - BUKUKU</title>
    <!-- CSS -->
    <link rel="stylesheet" href="style.css" />
    <!-- CND Tailwind
    <script src="https://cdn.tailwindcss.com"></script> -->

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "brand-yellow": "#DFEF45",
                        "brand-blue": "#5142F5",
                        "brand-red": "#EF4444",
                        "brand-bg": "#FFFCF3",
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="/style.css">
    
</head>

<body class="bg-brand-bg text-gray-900">

    <div id="navbar-placeholder"></div>

    <main class="max-w-6xl mx-auto px-6 pt-28 pb-16">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">

            <!-- Cover -->
            <div class="bg-gray-200 w-full h-[500px] rounded-3xl flex items-center justify-center overflow-hidden shadow-md">
                <span class="text-gray-400 font-semibold">Image Cover</span>
            </div>

            <!-- Detail -->
            <div class="flex flex-col gap-6">

                <h1 class="text-4xl font-black text-brand-blue leading-tight">
                    Funiculi Funicula 2
                </h1>

                <div class="space-y-3 text-lg">
                    <p><span class="text-gray-500">Penulis</span><br>
                        <span class="font-semibold">Toshikazu Kawaguchi</span>
                    </p>

                    <p><span class="text-gray-500">Tahun</span><br>
                        <span class="font-semibold">2021</span>
                    </p>

                    <p><span class="text-gray-500">Penerbit</span><br>
                        <span class="font-semibold">Gramedia Pustaka Utama</span>
                    </p>

                    <div>
                        <span class="text-gray-500">Kategori</span><br>
                        <span
                            class="inline-block mt-1 bg-brand-red text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Fantasi
                        </span>
                    </div>

                    <p>
                        <span class="text-gray-500">Stok</span><br>
                        <span class="font-semibold text-green-600">15 tersedia</span>
                    </p>
                </div>

                <!-- Button -->
                <div class="pt-4">
                    <a href="form-peminjaman.html" class="inline-flex items-center gap-3 bg-brand-blue text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-blue-700 transition shadow-lg"><i class="fa-solid fa-book"></i>Pinjam Buku</a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <div id="footer-placeholder"></div>

    <script>
         // navbar & footer biar bisa dipake ulang
            .then(res => res.text())
            .then(data => document.getElementById('navbar-placeholder').innerHTML = data);

        fetch('../components/footer.html')
            .then(res => res.text())
            .then(data => document.getElementById('footer-placeholder').innerHTML = data);
        </script>

    <script>
        // data dummy buku sementara
        const bookData = [
            { id: 1, title: "Funiculi Funicula 2", author: "Toshikazu Kawaguchi", year: 2021, category: "Fantasi", stock: 15 },
            { id: 2, title: "Bandit Bandit Berkelas", author: "Tere Liye", year: 2025, category: "Drama", stock: 5 },
            // ... tambah lagi sesuai kebutuhan
        ];

        // Ngambil id dari URL
        const urlParams = new URLSearchParams(window.location.search);
        const bookId = parseInt(urlParams.get('id'));

        // Buat nyari data buku sesuai id
        const selectedBook = bookData.find(b => b.id === bookId);

        // Nampilin data buku ke halaman
        if (selectedBook) {
            document.querySelector('h1').innerText = selectedBook.title;
            // buat update data lain
            // document.getElementById('author').innerText = selectedBook.author;
        } else {
            // kalau buku ga ketemu
            document.querySelector('h1').innerText = "Buku Tidak Ditemukan";
        }
    </script>
</body>

</html>