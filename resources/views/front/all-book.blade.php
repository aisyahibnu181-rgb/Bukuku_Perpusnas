<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Semua Buku - BUKUKU</title>
  
  <!-- CDN Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
<style>
    
  /* Buat ngilangin scroll bar nya */
  Menghilangkan scrollbar agar terlihat bersih saat gerak
  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }
  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }

</style>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

</head>
<body class="bg-brand-bg text-gray-900">

  <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  <!-- Header -->
  <header class="max-w-[1400px] mx-auto py-12 px-8 flex flex-col md:flex-row items-center gap-10">

    <div class="w-full md:w-1/2 flex justify-center md:justify-end">
      <img src="../assets/maskot.png" class="w-[500px] md:w-[650px] lg:w-[750px] object-contain">
    </div>

    <div class="w-full md:w-1/2 text-center md:text-left">

      <h1 class="text-3xl md:text-4xl font-black text-brand-blue mb-4">
        Selamat Datang di BUKUKU
      </h1>

      <p class="text-gray-600 mb-6 text-sm md:text-base max-w-md">
        Temukan, baca, dan pinjam buku favoritmu dari genggamanmu
      </p>

      <a href="#" class="inline-flex items-center gap-2 border-2 border-brand-blue text-brand-blue px-6 py-2 rounded-full text-sm font-semibold hover:bg-brand-blue hover:text-white transition">
        Lihat Buku Terbaru <i class="fa-solid fa-arrow-right text-xs"></i>
      </a>

    </div>
  </header>

  <!-- Search -->
  <section class="max-w-[1000px] mx-auto px-8 mb-16">
    <div class="bg-white p-2 rounded-full shadow flex items-center gap-2">

      <input type="text" placeholder="Cari buku..." class="w-full px-6 py-3 rounded-full outline-none text-sm placeholder-gray-400">

      <button class="flex items-center gap-2 bg-brand-blue text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-opacity-90 hover:scale-105 active:scale-95 transition">
        <i class="fa-solid fa-magnifying-glass text-xs"></i>
        Cari
      </button>

    </div>
  </section>

  <!-- Buku per Kategori -->
  <section class="max-w-[1400px] mx-auto px-8 py-10">

    <h2 class="text-3xl font-bold text-brand-blue mb-10">
      Semua Buku Berdasarkan Kategori
    </h2>

    <div id="book-container"></div>
  </section>

   <!-- Section Penerbit Buku -->
<section class="py-12 my-12 border-y border-gray-100 overflow-hidden">
  <div id="publisher-carousel" class="flex overflow-x-auto no-scrollbar py-2">
    <div class="carousel-track flex items-center gap-24 px-10 w-max">
      <img src="../assets/nasmedia.png" class="h-20 object-contain transition">
      <img src="../assets/gramedia.png" class="h-20 object-contain transition">
      <img src="../assets/penerbiterlangga.png" class="h-20 object-contain transition">
      <img src="../assets/gagasmedia.png" class="h-20 object-contain transition">
    </div>
  </div>
</section>

  <!-- Footer -->
  <div id="footer-placeholder"></div>

  <script>
    // DATA
    const books = Array.from({ length: 27 }, (_, i) => ({
      id: i + 1,
      title: `Judul Buku ${i + 1}`,
      author: "Penulis Buku",
      category: ["Self-Improvement", "Fiksi Sejarah", "Fantasi", "Thriller Politik", "Komik"][i % 5]
    }));

    // RENDER PER KATEGORI
    function renderBooks() {
      const container = document.getElementById("book-container");
      container.innerHTML = "";

      const categories = [...new Set(books.map(b => b.category))];

      categories.forEach(category => {
        const list = books.filter(b => b.category === category);

        container.innerHTML += `
          <div class="mb-16">

            <h3 class="text-xl font-bold text-brand-red mb-6">
              ${category}
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
              ${list.map(book => `
                <a href="../pages/detail-book.html?id=${book.id}"
                  class="flex flex-col group hover:-translate-y-2 transition">

                  <div class="h-64 bg-brand-blue rounded-t-2xl flex items-center justify-center">
                    <span class="text-white opacity-30 text-2xl font-bold">
                      BUKU ${book.id}
                    </span>
                  </div>

                  <div class="bg-brand-yellow p-4 rounded-b-2xl">
                    <h4 class="font-bold text-brand-blue truncate">
                      ${book.title}
                    </h4>
                    <p class="text-sm text-brand-blue opacity-70">
                      ${book.author}
                    </p>
                  </div>

                </a>
              `).join("")}
            </div>

          </div>
        `;
      });
    }

    // LOAD COMPONENT
    function loadComponent(id, file) {
      fetch(file)
        .then(res => res.text())
        .then(data => document.getElementById(id).innerHTML = data);
    }

    // INIT
    document.addEventListener("DOMContentLoaded", () => {
      renderBooks();
      loadComponent("navbar-placeholder", "../components/navbar.html");
      loadComponent("footer-placeholder", "../components/footer.html");
    });
  </script>

<!-- JS -->
  <script src="../main.js"></script>

</body>

</html>