<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()

// Helper untuk mengecek menu navigasi yang sedang aktif
const isActive = (path) => {
  if (path === '/') {
    return page.url === '/'
  }
  return page.url.startsWith(path)
}
</script>

<template>
  <div
    class="min-h-screen overflow-x-hidden bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
    style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
  >
    <!-- Navbar Editorial (Gaya Anatomy Atelier) -->
    <nav class="sticky top-0 z-50 border-b border-[#EAE2D6] bg-[#FBF8F3]/85 backdrop-blur-md">
      <div class="mx-auto flex max-w-[1600px] items-center justify-between px-4 py-3.5 lg:px-8">
        
        <!-- Logo Editorial Serif -->
        <Link href="/" class="group flex items-center gap-2.5">
          <div class="flex h-8 w-8 items-center justify-center rounded-xl border border-[#ECCDC4] bg-[#FDF2F0] text-sm font-semibold text-[#C85A4A] transition-transform duration-200 group-hover:scale-105"
               style="font-family: 'Playfair Display', 'Georgia', serif;">
            C
          </div>
          <span
            class="flex items-start text-2xl font-normal tracking-tight text-[#2B241E]"
            style="font-family: 'Playfair Display', 'Georgia', serif;"
          >
            Clinicore
            <span class="ml-0.5 mt-0.5 text-xs font-bold text-[#E07A6B]">✦</span>
          </span>
        </Link>

        <!-- Menu Navigasi Tengah (Pil Aktif Lembut seperti Referensi) -->
        <div class="hidden items-center gap-2 md:flex">
          <Link
            href="/"
            class="rounded-full border px-4 py-2 text-sm font-medium transition-all duration-200"
            :class="isActive('/')
              ? 'border-[#ECCDC4] bg-[#F7EBE7] text-[#2B241E] shadow-2xs'
              : 'border-transparent text-[#6B6054] hover:bg-[#F3ECE2]/60 hover:text-[#2B241E]'"
          >
            Beranda
          </Link>

          <Link
            href="/modul"
            class="rounded-full border px-4 py-2 text-sm font-medium transition-all duration-200"
            :class="isActive('/modul')
              ? 'border-[#ECCDC4] bg-[#F7EBE7] text-[#2B241E] shadow-2xs'
              : 'border-transparent text-[#6B6054] hover:bg-[#F3ECE2]/60 hover:text-[#2B241E]'"
          >
            Modul Anatomi
          </Link>

          <Link
            href="/games"
            class="rounded-full border px-4 py-2 text-sm font-medium transition-all duration-200"
            :class="isActive('/games')
              ? 'border-[#ECCDC4] bg-[#F7EBE7] text-[#2B241E] shadow-2xs'
              : 'border-transparent text-[#6B6054] hover:bg-[#F3ECE2]/60 hover:text-[#2B241E]'"
          >
            Games
          </Link>

          <Link
            href="/peringkat"
            class="rounded-full border px-4 py-2 text-sm font-medium transition-all duration-200"
            :class="isActive('/peringkat')
              ? 'border-[#ECCDC4] bg-[#F7EBE7] text-[#2B241E] shadow-2xs'
              : 'border-transparent text-[#6B6054] hover:bg-[#F3ECE2]/60 hover:text-[#2B241E]'"
          >
            Papan Peringkat
          </Link>
        </div>

        <!-- Bagian Kanan: Profil Pengguna / Auth -->
        <div class="flex items-center gap-3">
          <template v-if="page.props.auth.user">
            <Link
              href="/profile"
              class="group flex items-center gap-2.5 rounded-full border border-[#EAE2D6] bg-[#FFFDFB] py-1 pl-1.5 pr-3.5 text-sm font-medium text-[#2B241E] shadow-2xs transition-colors hover:border-[#ECCDC4]"
            >
              <!-- Lingkaran Avatar Bergaris Ganda seperti Referensi -->
              <div class="flex h-8 w-8 items-center justify-center rounded-full border border-[#D48C7E] p-0.5">
                <img
                  v-if="page.props.auth.user.profile_picture_url"
                  :src="page.props.auth.user.profile_picture_url"
                  alt="Foto Profil"
                  class="h-full w-full rounded-full object-cover"
                >
                <span
                  v-else
                  class="flex h-full w-full items-center justify-center rounded-full bg-[#D98A7C] text-xs font-bold text-white"
                >
                  {{ page.props.auth.user.username.charAt(0).toUpperCase() }}
                </span>
              </div>

              <span class="hidden text-xs font-semibold tracking-wide text-[#4A4036] sm:inline">
                {{ page.props.auth.user.username }}
              </span>
            </Link>

            <Link
              href="/logout"
              method="post"
              as="button"
              class="rounded-full border border-transparent px-3 py-1.5 text-xs font-semibold text-[#8C7F72] transition-colors hover:border-[#EAE2D6] hover:bg-[#FFFDFB] hover:text-[#C85A4A]"
            >
              Keluar
            </Link>
          </template>

          <template v-else>
            <Link
              href="/login"
              class="rounded-full px-4 py-2 text-sm font-semibold text-[#5C5147] transition-colors hover:bg-[#F3ECE2]/60 hover:text-[#2B241E]"
            >
              Masuk
            </Link>
            <Link
              href="/register"
              class="rounded-full bg-[#2B241E] px-5 py-2 text-sm font-semibold text-[#FFFDFB] shadow-2xs transition-colors hover:bg-[#C85A4A]"
            >
              Daftar
            </Link>
          </template>
        </div>

      </div>
    </nav>

    <!-- Konten Halaman -->
    <main>
      <slot />
    </main>
  </div>
</template>