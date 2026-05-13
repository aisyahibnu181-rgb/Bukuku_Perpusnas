<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buku Dipinjam - BUKUKU</title>

    <!-- CDN Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- buat nambahin warna custom ke tailwind -->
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

</head>
<body class="bg-brand-bg text-gray-900">
    
    <!-- Navbar -->
    <div id="navbar-placeholder"></div>

    <!-- Heading -->
    <main class="max-w-4xl mx-auto px-8 py-12">

        <h1 class="text-3xl font-bold text-brand-blue mb-8">Buku yang Sedang Dipinjam</h1>

        <div class="space-y-6" id="list-buku">
            </div>
    </main>

    <!-- Footer -->
    <div id="footer-placeholder"></div>

    <!-- Untuk Navbar & Footer -->
    <script>
        // manggul navbar & footer biar ga nulis ulang tiap page 
        fetch('../components/navbar.html')
            .then(res => res.text())
            .then(data => document.getElementById('navbar-placeholder').innerHTML = data);

        fetch('../components/footer.html')
            .then(res => res.text())
            .then(data => document.getElementById('footer-placeholder').innerHTML = data);

        // ngambil tempat buat nampilin list buku
        const listBuku = document.getElementById('list-buku');
        for (let i = 1; i <= 8; i++) {
            listBuku.innerHTML += `
                <div class="border-2 border-brand-blue/20 bg-white p-6 rounded-2xl flex gap-6 hover:shadow-lg transition-shadow">

                     <!-- cover buku -->
                    <div class="w-24 h-32 bg-brand-blue/10 rounded-lg flex-shrink-0 flex items-center justify-center text-brand-blue font-bold">Cover</div>

                    <!-- isi data buku -->
                    <div class="flex flex-col justify-center">

                        <h2 class="text-xl font-bold text-brand-blue">Judul Buku ${i}</h2>

                        <p class="text-sm text-gray-500 mb-2">Dipinjam: 24 Juli 2026 | Kembali Sebelum: 12 September 2026</p>

                        <span class="bg-red-100 text-brand-red text-xs font-bold px-3 py-1 rounded-full w-fit">Masih ada ${i} hari</span>

                        <p class="text-sm font-semibold mt-2 text-brand-blue">Status: Di Pinjam</p>
                    </div>
                </div>
            `;}
    </script>
</body>
</html>