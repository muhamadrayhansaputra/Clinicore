<!-- resources/js/Layouts/AppLayout.vue -->
<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <div class="min-h-screen bg-slate-50 text-slate-800 font-sans selection:bg-teal-500 selection:text-white overflow-x-hidden">
    
    <!-- Navbar (Satu untuk semua halaman) -->
    <nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-lg border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <Link href="/" class="flex items-center gap-2">
          <div class="w-8 h-8 bg-teal-600 rounded-lg flex items-center justify-center font-bold text-white tracking-tighter">C</div>
          <span class="text-xl font-extrabold text-slate-900 tracking-tight">Clinicore<span class="text-teal-600">.</span></span>
        </Link>
        
        <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-slate-500">
          <Link href="/" class="hover:text-teal-600 transition-colors">Beranda</Link>
          <Link href="/modul" class="hover:text-teal-600 transition-colors">Modul Anatomi</Link>
          <Link href="/games" class="hover:text-teal-600 transition-colors">Games</Link>
          <Link href="/peringkat" class="hover:text-teal-600 transition-colors">Papan Peringkat</Link>
        </div>

        <Link href="/games" class="hidden md:inline-flex px-5 py-2 text-sm font-bold text-white bg-slate-900 rounded-full hover:bg-teal-600 transition-colors">
          Mulai Sesi
        </Link>
      </div>
    </nav>

    <!-- Ini setara dengan @yield('content') di Blade -->
    <main>
      <slot />
    </main>
    
  </div>
</template>