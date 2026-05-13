
@extends('base')
@section('title', 'Daftar Peminjaman')
@section('content')
   <div class="p-6 max-w-7xl mx-auto flex flex-col gap-5">

       {{-- ── Heading ── --}}
       <div class="flex items-center justify-between flex-wrap gap-3 animate-fade-up">
           <div>
               <h1 class="text-[22px] font-extrabold text-gray-900 leading-tight" style="font-family:'Sora',sans-serif">
                   Daftar Peminjaman
               </h1>
               <p class="text-sm text-gray-400 mt-0.5">Kelola semua pengajuan peminjaman buku</p>
           </div>
       </div>

       {{-- ── Stats ── --}}
       <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 animate-fade-up delay-2">
           <div class="bg-white rounded-2xl border border-gray-100 p-4 flex items-center gap-3">
               <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center text-gray-500">
                   <i class="ri-book-open-line text-lg"></i>
               </div>
               <div>
                   <div class="font-extrabold text-xl text-gray-900" style="font-family:'Sora',sans-serif">
                       <div>{{ $totalAll }}</div>
                   </div>
                   <div class="text-xs text-gray-400">Total</div>
               </div>
           </div>