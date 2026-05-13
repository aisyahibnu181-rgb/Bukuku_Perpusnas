<nav class="fixed top-3 left-1/2 -translate-x-1/2 z-50 bg-brand-yellow px-6 md:px-8 py-3 flex justify-between items-center rounded-3xl shadow-sm w-[96%] max-w-[1400px]">

    <div class="text-2xl font-black text-brand-blue tracking-tighter">
      BUKUKU
    </div>
  
    <div class="hidden md:flex space-x-10 font-bold text-sm">
      <a href="#" class="text-lg hover:text-brand-blue transition">Buku Terbaru</a>
      <a href="#" class="text-lg hover:text-brand-blue transition">Kategori</a>
      <a href="#" class="text-lg hover:text-brand-blue transition">Testimoni</a>
    </div>
  
    <div class="flex items-center space-x-4">
      <a href="#" class="hidden md:block border-2 border-black rounded-full px-8 py-2 font-semibold hover:bg-[#5142F5] hover:text-white transition">
        Login
      </a>
  
      <button id="menu-btn" class="block md:hidden focus:outline-none">
        <svg class="w-8 h-8 text-brand-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
        </svg>
      </button>
    </div>
  
    <div id="mobile-menu" class="hidden absolute top-full left-0 right-0 mt-2 bg-brand-yellow rounded-2xl shadow-lg p-6 flex flex-col space-y-4 md:hidden border-t border-black/5">
      <a href="#" class="text-lg font-bold hover:text-brand-blue transition">Buku Terbaru</a>
      <a href="#" class="text-lg font-bold hover:text-brand-blue transition">Kategori</a>
      <a href="#" class="text-lg font-bold hover:text-brand-blue transition">Testimoni</a>
      <hr class="border-black/10">
      <a href="#" class="text-center border-2 border-black rounded-full px-8 py-2 font-semibold hover:bg-[#5142F5] hover:text-white transition">
        Login
      </a>
    </div>
  
  </nav>
  
  <!-- Untuk Nambahin Humberger -->
  <script>
    // ngambil tombol menu & menu mobile
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
  
    // buka/tutup navbar mobile pas tombol di klik
    btn.addEventListener('click', () => {
    // ngilangin / munculin menu
      menu.classList.toggle('hidden');
    // ubah display jadi flex pas menu muncul
      menu.classList.toggle('flex');
    });
  </script>