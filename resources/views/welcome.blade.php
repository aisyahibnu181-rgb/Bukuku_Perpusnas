<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BUKUKU</title>
  <!-- CSS -->
  <link rel="stylesheet" href="style.css" />

  <!-- CND Tailwind
  <script src="https://cdn.tailwindcss.com"></script> -->

  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"rel="stylesheet" />
  
  <script> tailwind.config = {
      theme: {
        extend: {
          colors: {
            "brand-yellow": "#DFEF45",
            "brand-blue": "#5142F5",
            "brand-red": "#EF4444",
            "brand-green": "#54A966",
            "brand-bg": "#FFFCF3",
          },
          // Font Style
          fontFamily: {sans: ["Poppins", "sans-serif"],},
        },
      },
    };
  </script>

  {{-- Ini Gunanya untuk mengatur font si icon nya  --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />

</head>
<body class="bg-brand-bg text-gray-900 overflow-x-hidden">

  <!-- Navbar -->
  <div id="navbar-placeholder"></div>

  {{-- Heading --}}
  <header class="w-[95%] max-w-[1400px] mx-auto py-12 pt-32">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      <div class="lg:col-span-7 flex flex-col">
        <div class="mb-4">
          <span class="bg-brand-yellow text-brand-blue text-xs font-bold px-4 py-2 rounded-full inline-flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-brand-blue"></span>Perpustakaan Digital</span>
        </div>

        <div class="bg-brand-blue text-white rounded-[2.5rem] p-10 lg:p-12 flex flex-col flex-grow shadow-lg">
          <div class="mb-8">

            <h1 class="text-[2.5rem] lg:text-[4rem] font-black leading-[1.1] mb-6">Baca Lebih Mudah <br />
              <span class="text-brand-yellow">Kapan Saja!</span>
            </h1>

            <p class="text-sm lg:text-base leading-relaxed max-w-lg opacity-90 font-regular">
              Akses ribuan koleksi buku pelajaran dan refensi. Pinjam langsung
              tanpa perlu daftar akun - cukup pilih buku da isi data diri
              kamu.
            </p>

          </div>

          <div class="flex flex-wrap gap-4 mb-10">
            <button class="bg-brand-yellow text-brand-blue font-bold py-3 px-8 rounded-xl hover:-translate-y-1 transition flex items-center gap-2"><i class="fa-solid fa-book-open"></i> Lihat Koleksi</button>
            <button class="border border-brand-yellow text-white font-bold py-3 px-8 rounded-xl hover:bg-brand-yellow hover:text-brand-blue transition flex items-center gap-2">CaraMeminjam <i class="fa-solid fa-arrow-right text-sm"></i></button>
          </div>
          <div class="flex flex-wrap gap-10 lg:gap-14 mb-12">
            <div>
              <h3 class="text-3xl lg:text-4xl font-black">230+</h3>
              <p class="text-xs font-medium opacity-80 mt-1">Judul Buku</p>
            </div>
            <div>
              <h3 class="text-3xl lg:text-4xl font-black">12</h3>
              <p class="text-xs font-medium opacity-80 mt-1">Kategori</p>
            </div>
            <div>
              <h3 class="text-3xl lg:text-4xl font-black">86+</h3>
              <p class="text-xs font-medium opacity-80 mt-1">Peminjam Aktif</p>
            </div>
          </div>
          <div class="bg-brand-yellow rounded-full p-2.5 flex justify-between items-center mt-auto">
            <span class="text-brand-blue font-semibold text-xl ml-2">Lihat Buku</span>
            <button class="bg-brand-red w-12 h-12 rounded-full flex items-center justify-center text-white hover:bg-red-600 transition shadow-md"><i class="fa-solid fa-arrow-right"></i></button>
          </div>
        </div>
      </div>

      <div class="lg:col-span-5 flex gap-8 h-full min-h-[500px] pt-[44px]">
        <div class="flex flex-col gap-8 w-1/2">
          <div class="bg-brand-blue rounded-[2.5rem] flex-1 shadow-lg hover:-translate-y-1 transition duration-300">
          </div>
          <div class="bg-brand-yellow rounded-[2.5rem] flex-1 shadow-lg hover:-translate-y-1 transition duration-300">
          </div>
        </div>
        <div class="bg-brand-red rounded-[2.5rem] w-1/2 shadow-lg hover:-translate-y-1 transition duration-300"></div>
      </div>
    </div>
  </header>

  <!-- Section Koleksi Terbaru -->
  <section class="w-[95%] max-w-[1400px] mx-auto py-16 overflow-hidden mt-10 relative">
    <div class="hidden lg:block absolute right-[-5%] top-[30%] w-[400px] h-[400px] bg-brand-red z-0 rotate-45 origin-center"></div>
    <div class="text-center mb-14 relative z-10">
      <span class="bg-brand-yellow text-brand-blue text-sm font-bold px-5 py-2 rounded-full inline-block mb-6">Koleksi Terbaru</span>

      <div>
        <div class="relative inline-flex items-center justify-center">
          <i class="fa-solid fa-magnifying-glass absolute left-[-15px] lg:left-[-20px] top-[30%] lg:top-[1%] text-brand-red text-[2.5rem] lg:text-[3.5rem] -scale-x-100 rotate-[10deg] z-20"></i>
          <h2 class="text-[3.5rem] lg:text-[4.5rem] font-black text-brand-blue relative z-10 tracking-tight leading-none px-4">Buku Terbaru</h2>
          <i class="fa-solid fa-arrow-pointer absolute right-[-10px] lg:right-[-5px] bottom-[10px] lg:top-[45px] text-brand-red text-[3rem] rotate-[1deg] z-20"></i>
        </div>

        <p class="text-sm lg:text-[15px] font-medium text-gray-700 mt-6 mb-12 max-w-lg mx-auto leading-relaxed">
          Temukan koleksi buku terbaru yang baru saja ditambahkan ke<br />
          perpustakaan kami.
        </p>
      </div>

      <div id="book-carousel" class="flex overflow-x-auto no-scrollbar py-4 cursor-grab active:cursor-grabbing relative z-10">
        <div class="carousel-track flex gap-6 px-4 w-max">

          <div class="w-64 flex-none flex flex-col group hover:-translate-y-2 transition duration-300">
            <div class="w-full h-[340px] bg-gray-200 rounded-t-[2.5rem] border-[1.5px] border-brand-blue border-b-0 overflow-hidden">
              <img src="assets/bumi manusia.png" alt="Pulang" class="w-full h-full object-cover" />
            </div>

            <div class="bg-brand-yellow px-5 py-4 flex flex-col justify-center">
              <h3 class="font-bold text-lg text-brand-blue leading-tight mb-2">Bumi Manusia</h3>
              <span class="border border-brand-blue text-brand-blue text-[10px] font-semibold px-4 py-1.5 rounded-full w-max inline-block">Thriller Politik</span>
            </div>
          </div>

          <div class="w-64 flex-none flex flex-col group hover:-translate-y-2 transition duration-300">
            <div class="w-full h-[340px] bg-gray-200 rounded-t-[2.5rem] border-[1.5px] border-brand-blue border-b-0 overflow-hidden">
              <img src="assets/tanah para bandit.png" alt="Tanah Para Bandit" class="w-full h-full object-cover" />
            </div>

            <div class="bg-brand-yellow px-5 py-4 flex flex-col justify-center">
              <h3 class="font-bold text-lg text-brand-blue leading-tight mb-2">Tanah Para Bandit</h3>
              <span class="border border-brand-blue text-brand-blue text-[10px] font-semibold px-4 py-1.5 rounded-full w-max inline-block">Thriller Politik</span>
            </div>
          </div>

          <div class="w-64 flex-none flex flex-col group hover:-translate-y-2 transition duration-300">
            <div class="w-full h-[340px] bg-gray-200 rounded-t-[2.5rem] border-[1.5px] border-brand-blue border-b-0 overflow-hidden">
              <img src="assets/bandit bandit berkelas.png" alt="Bandit Bandit Berkelas" class="w-full h-full object-cover" />
            </div>

            <div class="bg-brand-yellow px-5 py-4 flex flex-col justify-center">
              <h3 class="font-bold text-lg text-brand-blue leading-tight mb-2">Bandit Bandit Berkelas</h3>
              <span class="border border-brand-blue text-brand-blue text-[10px] font-semibold px-4 py-1.5 rounded-full w-max inline-block">Thriller Politik</span>
            </div>
          </div>

          <div class="w-64 flex-none flex flex-col group hover:-translate-y-2 transition duration-300">
            <div class="w-full h-[340px] bg-gray-200 rounded-t-[2.5rem] border-[1.5px] border-brand-blue border-b-0 overflow-hidden">
              <img src="assets/dona dona.png" alt="Pulang" class="w-full h-full object-cover" />
            </div>

            <div class="bg-brand-yellow px-5 py-4 flex flex-col justify-center">
              <h3 class="font-bold text-lg text-brand-blue leading-tight mb-2">Dona Dona</h3>
              <span class="border border-brand-blue text-brand-blue text-[10px] font-semibold px-4 py-1.5 rounded-full w-max inline-block">Thriller Politik</span>
            </div>
          </div>

          <div class="w-64 flex-none flex flex-col group hover:-translate-y-2 transition duration-300">
            <div class="w-full h-[340px] bg-gray-200 rounded-t-[2.5rem] border-[1.5px] border-brand-blue border-b-0 overflow-hidden">
              <img src="assets/Funiculi Funicula 2.png" alt="Pulang" class="w-full h-full object-cover" />
            </div>

            <div class="bg-brand-yellow px-5 py-4 flex flex-col justify-center">
              <h3 class="font-bold text-lg text-brand-blue leading-tight mb-2">Funiculi Funicula 2</h3>
              <span class="border border-brand-blue text-brand-blue text-[10px] font-semibold px-4 py-1.5 rounded-full w-max inline-block">Thriller Politik</span>
            </div>
          </div>
        </div>
      </div>

      <a href="pages/all-books.html" class="inline-flex items-center gap-2 border-2 border-brand-blue text-brand-blue text-sm font-bold px-6 py-2 rounded-full uppercase tracking-wider hover:bg-brand-blue hover:text-white transition mt-8 mb-6">
        Lihat Semua Buku
        <i class="fa-solid fa-arrow-right text-xs"></i>
      </a>
  </section>

  {{-- Ini pokok nya buat rapihin landing pages --}}
  <section class="w-[95%] max-w-[1400px] mx-auto pt-2 pb-16 relative z-10 overflow-hidden">
    <div class="hidden lg:block absolute left-[-8%] top-[30%] w-[450px] h-[450px] bg-brand-green -z-10 rotate-12" style="
          clip-path: polygon(
            50% 0%,
            62% 38%,
            100% 50%,
            62% 62%,
            50% 100%,
            38% 62%,
            0% 50%,
            38% 38%
          );"></div>

    <div class="text-center mb-14 relative z-10 flex flex-col items-center">

      <span
        class="bg-brand-yellow text-brand-blue text-sm font-bold px-6 py-2 rounded-full inline-block uppercase tracking-wider mb-4">
        JELAJAH
      </span>

      <div class="relative inline-flex items-center justify-center">
        <h2
          class="text-[3.5rem] lg:text-[4.5rem] font-black text-brand-blue relative z-10 tracking-tight leading-none px-4">
          Kategori Buku
        </h2>
        <span
          class="absolute right-[-20px] lg:right-[-40px] bottom-[5px] lg:bottom-[10px] text-[2.5rem] lg:text-[3.5rem] rotate-[15deg] z-20 drop-shadow-md cursor-default">📖</span>
      </div>

    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 relative z-10">
      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">Fiksi</h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">
          43 Buku
        </p>
      </div>

      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">
          Self - Improvement
        </h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">
          34 Buku
        </p>
      </div>

      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">Non - Fiksi</h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">
          50 Buku
        </p>
      </div>

      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">Fiksi Sejarah</h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">
          60 Buku
        </p>
      </div>

      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">Fantasi</h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">
          79 Buku
        </p>
      </div>

      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">Thriller Politik</h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">
          82 Buku
        </p>
      </div>

      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">Sastra</h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">
          20 Buku
        </p>
      </div>

      <div
        class="bg-white rounded-[2rem] p-8 flex flex-col shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-2 transition duration-300">
        <div
          class="bg-gradient-to-br from-brand-blue to-purple-500 w-[70px] h-[70px] rounded-full flex items-center justify-center text-white text-2xl mb-6 shadow-md">
          <i class="fa-solid fa-book-open"></i>
        </div>
        <h4 class="font-bold text-gray-800 text-xl mb-2">Sci - Fi</h4>
        <p class="text-[11px] text-gray-400 font-medium leading-relaxed">16 Buku</p>
      </div>
    </div>
  </section>

  <!-- Section Testimoni -->
  <section class="w-[95%] max-w-[1400px] mx-auto py-16 relative z-10 mt-10 overflow-hidden">
    <div class="hidden lg:block absolute right-[-5%] top-[10%] w-[600px] h-[800px] bg-brand-green -z-10" style="clip-path: polygon(100% 0%, 10% 35%, 100% 90%, 50% 50%)"></div>
    <div class="text-center mb-16 relative z-10 flex flex-col items-center">
      <span class="bg-brand-yellow text-brand-blue text-sm font-bold px-6 py-2 rounded-full inline-block mb-4 uppercase tracking-wider">TESTIMONI</span>
      <div class="relative inline-flex items-center justify-center">
        <h2 class="text-[3.5rem] lg:text-[4.5rem] font-black text-brand-blue relative z-10 tracking-tight leading-none px-4">Apa Kata Mereka</h2>
        <i class="fa-regular fa-comment-dots absolute -right-8 lg:-right-12 top-[-10px] lg:top-[-15px] text-brand-red text-[3rem] lg:text-[4rem] z-20 bg-brand-bg rounded-full leading-none"></i>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 relative z-10">
      <div class="bg-brand-blue text-white p-7 lg:p-8 rounded-[1.5rem] shadow-lg flex flex-col justify-between hover:-translate-y-1 transition duration-300"><div>
          <div class="flex text-brand-yellow mb-5 text-xs gap-1">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
              class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm font-medium mb-6 leading-relaxed opacity-95">
            Lorem Ipsum is simply dummy text of the printing and typesetting
            industry.
          </p>
        </div>
        <div class="border-t-2 border-brand-red pt-5 flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center text-xs">
            <i class="fa-solid fa-user text-white"></i>
          </div>
          <span class="font-bold text-xs tracking-wide">Bla bla bla - apke</span>
        </div>
    </div>

        <div class="bg-brand-red text-white p-7 lg:p-8 rounded-[1.5rem] shadow-lg flex flex-col justify-between hover:-translate-y-1 transition duration-300"><div>
          <div class="flex text-brand-yellow mb-5 text-xs gap-1">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
              class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm font-medium mb-6 leading-relaxed opacity-95">
            Lorem Ipsum is simply dummy text of the printing and typesetting
            industry.
          </p>
        </div>

        <div class="border-t-2 border-brand-green pt-5 flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-brand-green flex items-center justify-center text-xs"><i class="fa-solid fa-user text-white"></i></div>
          <span class="font-bold text-xs tracking-wide">Bla bla bla - apke</span>
        </div>
    </div>

        <div class="bg-brand-green text-white p-7 lg:p-8 rounded-[1.5rem] shadow-lg flex flex-col justify-between hover:-translate-y-1 transition duration-300">

            <div>
            <div class="flex text-brand-yellow mb-5 text-xs gap-1">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p class="text-sm font-medium mb-6 leading-relaxed opacity-95">
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry.
            </p>
            </div>

            <div class="border-t-2 border-brand-blue pt-5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-brand-blue flex items-center justify-center text-xs">
                <i class="fa-solid fa-user text-white"></i>
            </div>
            <span class="font-bold text-xs tracking-wide">Bla bla bla - apke</span>
            </div>
        </div>

        <div class="bg-brand-green text-white p-7 lg:p-8 rounded-[1.5rem] shadow-lg flex flex-col justify-between hover:-translate-y-1 transition duration-300"><div>

            <div class="flex text-brand-yellow mb-5 text-xs gap-1">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>

            <p class="text-sm font-medium mb-6 leading-relaxed opacity-95">
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry.
            </p>

            </div>

            <div class="border-t-2 border-brand-blue pt-5 flex items-center gap-3">

            <div class="w-8 h-8 rounded-full bg-brand-blue flex items-center justify-center text-xs">
                <i class="fa-solid fa-user text-white"></i>
            </div>

            <span class="font-bold text-xs tracking-wide">Bla bla bla - apke</span>

            </div>
            </div>

            <div class="bg-brand-blue text-white p-7 lg:p-8 rounded-[1.5rem] shadow-lg flex flex-col justify-between hover:-translate-y-1 transition duration-300"><div>

            <div class="flex text-brand-yellow mb-5 text-xs gap-1">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>

            <p class="text-sm font-medium mb-6 leading-relaxed opacity-95">
                Lorem Ipsum is simply dummy text of the printing and typesetting
                industry.
            </p>

            </div>
            <div class="border-t-2 border-brand-red pt-5 flex items-center gap-3">

            <div class="w-8 h-8 rounded-full bg-brand-red flex items-center justify-center text-xs">
                <i class="fa-solid fa-user text-white"></i>
            </div>

            <span class="font-bold text-xs tracking-wide">Bla bla bla - apke</span>

            </div>
            </div>

        <div class="bg-brand-red text-white p-7 lg:p-8 rounded-[1.5rem] shadow-lg flex flex-col justify-between hover:-translate-y-1 transition duration-300"><div>

        <div class="flex text-brand-yellow mb-5 text-xs gap-1">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>

          <p class="text-sm font-medium mb-6 leading-relaxed opacity-95">
            Lorem Ipsum is simply dummy text of the printing and typesetting
            industry.
          </p>

        </div>

        <div class="border-t-2 border-brand-green pt-5 flex items-center gap-3">

          <div class="w-8 h-8 rounded-full bg-brand-green flex items-center justify-center text-xs">
            <i class="fa-solid fa-user text-white"></i>
          </div>

          <span class="font-bold text-xs tracking-wide">Bla bla bla - apke</span>

        </div>
      </div>
    </div>
  </section>

  <!-- Section Penerbit Buku -->
  <section class="py-12 my-12 border-y border-gray-100 overflow-hidden">
    <div id="publisher-carousel" class="flex overflow-x-auto no-scrollbar py-2">
      <div class="carousel-track flex items-center gap-24 px-10 w-max">
        <img src="/assets/nasmedia.png" class="h-20 object-contain transition">
        <img src="/assets/gramedia.png" class="h-20 object-contain transition">
        <img src="/assets/penerbiterlangga.png" class="h-20 object-contain transition">
        <img src="/assets/gagasmedia.png" class="h-20 object-contain transition">
      </div>
    </div>
  </section>

  <!-- Footer -->
  <div id="footer-placeholder"></div>

  <!-- memanggil component HTML dan JavaScript -->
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

  <!-- JS -->
  <script src="main.js"></script>
</body>

</html>