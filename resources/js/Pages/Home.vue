<script setup>
import { Head, Link } from '@inertiajs/vue3'
import App from '../Layouts/App.vue'
import { BeakerIcon, BookOpenIcon, TrophyIcon } from '@heroicons/vue/24/outline'
</script>

<template>
  <Head title="Beranda | Clinicore" />

  <App>
    
<div class="min-h-screen bg-slate-50 text-slate-800 font-sans selection:bg-teal-500 selection:text-white">
    <!-- Hero Section (Teks & Tipografi, Bebas Elemen 3D) -->
    <main class="max-w-7xl mx-auto px-6 pt-24 pb-32 flex flex-col items-center text-center">
      
      <!-- Label Status -->
      <div class="inline-flex items-center gap-2 px-3 py-1.5 mb-8 rounded-full bg-teal-50 border border-teal-100 text-teal-700 text-xs font-bold tracking-wide">
        <span class="relative flex h-2 w-2">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
        </span>
        Platform Edukasi Medis Mahasiswa
      </div>

      <!-- Headline -->
      <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight mb-8 leading-tight max-w-4xl">
        Kuasai Anatomi Manusia. <br>
        <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-500 to-cyan-600">Lebih Cepat, Lebih Tajam.</span>
      </h1>

      <!-- Deskripsi -->
      <p class="text-lg text-slate-600 mb-12 max-w-2xl font-medium leading-relaxed">
        Akses modul pembelajaran interaktif untuk Tulang, Otot, dan Organ. Uji pemahaman Anda melalui evaluasi berjangka waktu dan raih posisi teratas di papan peringkat akademik.
      </p>

      <!-- Tombol CTA -->
      <div class="flex flex-col sm:flex-row gap-4">
        <Link href="/modul" class="px-8 py-3.5 bg-teal-600 text-white rounded-full font-bold text-sm hover:bg-teal-700 transition-colors shadow-lg shadow-teal-500/30">
          Jelajahi Modul Pembelajaran
        </Link>
        <Link href="/games" class="px-8 py-3.5 bg-white border border-slate-200 text-slate-700 rounded-full font-bold text-sm hover:border-teal-500 hover:text-teal-600 transition-colors shadow-sm">
          Mulai Ujian Evaluasi &rarr;
        </Link>
      </div>
    </main>

    <!-- Grid Fitur Modern -->
    <section class="border-t border-slate-200 bg-white py-24">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <span class="text-sm font-bold font-heading text-teal-500">FEATURES</span>
          <h2 class="text-3xl font-bold mt-4 text-slate-900">Fitur Unggulan Clinicore</h2>
          <p class="text-slate-500 mt-4">Belajar anatomi manusia dengan cara yang lebih efektif dan menyenangkan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          
          <!-- Kartu Fitur 1 -->
          <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:border-teal-100 hover:bg-teal-50/50 transition-colors">
            <div class="w-12 h-12 bg-white shadow-sm border border-slate-100 flex items-center justify-center text-xl mb-6">
                <BookOpenIcon class="w-8 h-8 text-teal-600" />
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">3 Modul Pembelajaran</h3>
            <p class="text-slate-500 text-sm mb-4 leading-relaxed">
              Materi terstruktur yang membedah sistem kerangka (Tulang), jaringan Otot, dan Organ vital dalam 3 seksi halaman terpisah.
            </p>
            <a href="/modul" class="text-teal-600 text-sm font-bold hover:text-teal-700 transition-colors">Pelajari Lebih Lanjut &rarr;</a>
          </div>

          <!-- Kartu Fitur 2 -->
          <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:border-teal-100 hover:bg-teal-50/50 transition-colors">
            <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-slate-100 flex items-center justify-center text-xl mb-6">
                <BeakerIcon class="w-8 h-8 text-teal-600" />
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">3 Mode Games (6 Level)</h3>
            <p class="text-slate-500 text-sm mb-4 leading-relaxed">
              Uji pemahaman anatomi dengan mode Kuis, Teka-Teki Silang, dan Memory Card. Setiap mode memiliki 6 level dengan 5 soal.
            </p>
            <Link href="/games" class="text-teal-600 text-sm font-bold hover:text-teal-700 transition-colors">Mulai bermain &rarr;</Link>
          </div>

          <!-- Kartu Fitur 3 -->
          <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:border-teal-100 hover:bg-teal-50/50 transition-colors">
            <div class="w-12 h-12 bg-white rounded-xl shadow-sm border border-slate-100 flex items-center justify-center text-xl mb-6">
                <TrophyIcon class="h-8 w-8 text-teal-600" />
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">Papan Peringkat Real-time</h3>
            <p class="text-slate-500 text-sm mb-4 leading-relaxed">
              Kumpulkan poin, perbaiki time-count Anda, dan raih lencana khusus (badges) untuk memuncaki papan skor di kelas Anda.
            </p>
            <a href="/peringkat" class="text-teal-600 text-sm font-bold hover:text-teal-700 transition-colors">Pelajari Lebih Lanjut &rarr;</a>
          </div>

        </div>
      </div>
    </section>
</div>
  </App>
</template>