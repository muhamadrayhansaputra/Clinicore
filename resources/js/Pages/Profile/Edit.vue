<script setup>
import App from '@/Layouts/App.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const page = usePage();
</script>

<template>
  <Head title="Profil Akun | Clinicore" />

  <App>
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto max-w-6xl px-5 py-10 sm:px-6 sm:py-14">
        
        <!-- Judul Halaman Editorial -->
        <header class="mb-8 border-b border-[#EAE2D6] pb-6">
          <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
            <span>Pengaturan Akun</span>
          </div>
          <h1
            class="mt-2 text-3xl font-normal tracking-tight text-[#2B241E] sm:text-4xl"
            style="font-family: 'Playfair Display', 'Georgia', serif;"
          >
            Profil & Preferensi
          </h1>
          <p class="mt-1.5 text-sm text-[#7A6F64]">
            Kelola identitas pemain, foto profil, dan keamanan akun Clinicore Anda.
          </p>
        </header>

        <!-- Layout Grid 12 Kolom (Kiri: Kartu Profil Sticky, Kanan: Form Pengaturan) -->
        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-12">
          
          <!-- Kolom Kiri (4 Kolom): Kartu Identitas Pemain (Sticky) -->
          <aside class="lg:sticky lg:top-24 lg:col-span-4">
            <div class="overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] shadow-[0_4px_24px_rgba(43,36,30,0.03)]">
              <!-- Banner Pita Pastel -->
              <div class="h-24 w-full bg-gradient-to-br from-[#FDF2F0] via-[#FCF5C7]/70 to-[#F7F5FD]" />

              <div class="px-6 pb-7 text-center">
                <!-- Avatar Melingkar Mengambang di Atas Banner -->
                <div class="-mt-12 mb-4 inline-flex h-24 w-24 items-center justify-center rounded-full border-2 border-[#D48C7E] bg-[#FFFDFB] p-1 shadow-sm">
                  <img
                    v-if="page.props.auth.user.profile_picture_url"
                    :src="page.props.auth.user.profile_picture_url"
                    :alt="`Foto profil ${page.props.auth.user.username}`"
                    class="h-full w-full rounded-full object-cover"
                  >
                  <span
                    v-else
                    class="flex h-full w-full items-center justify-center rounded-full bg-[#FDF2F0] text-3xl font-medium text-[#C85A4A]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ page.props.auth.user.username.charAt(0).toUpperCase() }}
                  </span>
                </div>

                <h2
                  class="text-2xl font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ page.props.auth.user.username }}
                </h2>
                <p v-if="page.props.auth.user.email" class="mt-1 truncate text-xs text-[#8C7F72]">
                  {{ page.props.auth.user.email }}
                </p>

                <!-- Lencana Status Akun -->
                <div class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3.5 py-1 text-[11px] font-semibold text-[#9E4234]">
                  <span class="h-1.5 w-1.5 rounded-full bg-[#C85A4A]" />
                  <span>Mahasiswa Aktif</span>
                </div>

                <!-- Garis Pemisah & Ringkasan Navigasi Cepat -->
                <div class="mt-6 border-t border-[#F2ECE2] pt-5 text-left">
                  <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
                    Navigasi Pengaturan
                  </p>
                  <nav class="flex flex-col gap-1.5 text-xs font-medium text-[#6B6054]">
                    <a href="#informasi-profil" class="flex items-center justify-between rounded-xl px-3 py-2 transition-colors hover:bg-[#FAF6F0] hover:text-[#2B241E]">
                      <span>Identitas & Foto Profil</span>
                      <span class="text-[#C85A4A]">&rarr;</span>
                    </a>
                    <a href="#keamanan-sandi" class="flex items-center justify-between rounded-xl px-3 py-2 transition-colors hover:bg-[#FAF6F0] hover:text-[#2B241E]">
                      <span>Keamanan Kata Sandi</span>
                      <span class="text-[#6E59CF]">&rarr;</span>
                    </a>
                    <a href="#hapus-akun" class="flex items-center justify-between rounded-xl px-3 py-2 text-[#B55445] transition-colors hover:bg-[#FDF2F0]/60">
                      <span>Penghapusan Akun</span>
                      <span>&rarr;</span>
                    </a>
                  </nav>
                </div>
              </div>
            </div>
          </aside>

          <!-- Kolom Kanan (8 Kolom): Kartu-Kartu Formulir -->
          <div class="flex flex-col gap-6 lg:col-span-8">
            
            <!-- Bagian 1: Informasi Profil -->
            <section
              id="informasi-profil"
              class="scroll-mt-24 rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8"
            >
              <div class="mb-6 flex items-center justify-between border-b border-[#F2ECE2] pb-3.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8C7F72]">
                  <span class="h-2 w-2 rounded-full bg-[#E07A6B]" />
                  <span>Identitas & Informasi Dasar</span>
                </div>
                <span class="text-[11px] font-medium text-[#A89B8C]">01</span>
              </div>
              <UpdateProfileInformationForm
                :must-verify-email="mustVerifyEmail"
                :status="status"
              />
            </section>

            <!-- Bagian 2: Keamanan Kata Sandi -->
            <section
              id="keamanan-sandi"
              class="scroll-mt-24 rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8"
            >
              <div class="mb-6 flex items-center justify-between border-b border-[#F2ECE2] pb-3.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8C7F72]">
                  <span class="h-2 w-2 rounded-full bg-[#6E59CF]" />
                  <span>Keamanan & Kata Sandi</span>
                </div>
                <span class="text-[11px] font-medium text-[#A89B8C]">02</span>
              </div>
              <UpdatePasswordForm class="max-w-xl" />
            </section>

            <!-- Bagian 3: Penghapusan Akun -->
            <section
              id="hapus-akun"
              class="scroll-mt-24 rounded-[28px] border border-[#ECCDC4] bg-[#FDF9F8] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.02)] sm:p-8"
            >
              <div class="mb-6 flex items-center justify-between border-b border-[#F3E2DD] pb-3.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#B55445]">
                  <span class="h-2 w-2 rounded-full bg-[#C85A4A]" />
                  <span>Zona Berbahaya</span>
                </div>
                <span class="text-[11px] font-medium text-[#C85A4A]">03</span>
              </div>
              <DeleteUserForm class="max-w-xl" />
            </section>

          </div>

        </div>
      </main>
    </div>
  </App>
</template>
