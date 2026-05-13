<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Peminjaman</title>

    <!-- CND Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- buat nambahin warna custom ke tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "brand-yellow": "#D9F043",
                        "brand-blue": "#4F46E5",
                        "brand-bg": "#F5F1E8",
                        "brand-red": "#F87171",
                    }
                }
            }
        }
    </script>
    
</head>
<body class="bg-brand-bg text-gray-900">

    <!-- Navbar -->
    <div id="navbar-placeholder"></div>

    <!-- contents -->
    <main class="pt-28 pb-20 px-4 flex justify-center">
        <div class="w-full max-w-3xl bg-gradient-to-br from-indigo-600 to-indigo-500 rounded-[40px] p-8 md:p-12 shadow-xl">

            <div class="bg-red-500 text-white font-bold px-6 py-3 rounded-full inline-flex items-center gap-2 mb-10">
                Form Peminjaman
            </div>

            <!-- form -->
            <form onsubmit="handleSubmit(event)" class="space-y-8">

                <div>
                    <label class="block text-white text-xl font-semibold mb-3">
                        Nama Lengkap
                    </label>
                    <input type="text" class="w-full p-4 rounded-2xl bg-white/30 text-white placeholder-white/70 outline-none focus:ring-2 focus:ring-brand-yellow" placeholder="">
                </div>

                <div>
                    <label class="block text-white text-xl font-semibold mb-3">
                        No. WhatsApp
                    </label>
                    <input type="tel" class="w-full p-4 rounded-2xl bg-white/30 text-white placeholder-white/70 outline-none focus:ring-2 focus:ring-brand-yellow" placeholder="">
                </div>

                <div>
                    <label class="block text-white text-xl font-semibold mb-3">
                        Durasi Peminjaman
                    </label>
                    <input type="number" class="w-full p-4 rounded-2xl bg-white/30 text-white placeholder-white/70 outline-none focus:ring-2 focus:ring-brand-yellow" placeholder="">
                </div>

                <!-- button -->
                <button type="submit" class="w-full bg-brand-yellow text-indigo-700 font-bold py-4 rounded-full text-lg hover:scale-[1.02] transition">
                    Ajukan Peminjaman
                </button>
            </form>
        </div>
    </main>


    <!-- footer -->
  <div id="footer-placeholder"></div>

    <script>
    // 1. Load Components
    fetch('../components/navbar.html')
      .then(res => res.text())
      .then(data => document.getElementById('navbar-placeholder').innerHTML = data);

    fetch('../components/footer.html')
      .then(res => res.text())
      .then(data => document.getElementById('footer-placeholder').innerHTML = data);

    // 2. Loop Data Buku
    const listBuku = document.getElementById('list-buku');
    // ... sisa kode kamu tetap sama
  </script>

    <script>
        function handleSubmit(e) {
            e.preventDefault(); // biar gak reload

            // 👉 pindah halaman
            window.location.href = "peminjaman.html";
        }
    </script>

</body>

</html>