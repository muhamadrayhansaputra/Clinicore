<script setup>
import App from '@/Layouts/App.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    gameHistory: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const userDisplayName = computed(() => {
    const user = page.props.auth?.user;

    return user?.username || user?.name || user?.email || 'Pengguna';
});

const ratingColors = {
    D: 'text-[#2B241E]',
    C: 'text-[#7A6F64]',
    B: 'text-[#266B47]',
    A: 'text-[#2C4FB8]',
    S: 'text-[#D49B00]',
};

function formatDuration(seconds) {
    return `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`;
}
</script>

<template>
  <Head title="Profil Akun | Clinicore" />

  <App>
    <div
      class="min-h-[calc(100vh-73px)] bg-[#FBF8F3] text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
      style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
      <main class="mx-auto max-w-6xl px-5 py-10 sm:px-6 sm:py-14">
        
        <!-- Header halaman -->
        <header class="mb-8 border-b border-[#EAE2D6] pb-6">
          <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
            <span>Pengaturan Akun</span>
          </div>
          <h1
            class="mt-2 text-3xl font-normal tracking-tight text-[#2B241E] sm:text-4xl"
            style="font-family: 'Playfair Display', 'Georgia', serif;"
          >
            Profil &amp; Preferensi
          </h1>
          <p class="mt-1.5 text-sm text-[#7A6F64]">
            Kelola profil dan keamanan akun, serta lihat riwayat permainan Clinicore Anda.
          </p>
        </header>

        <!-- Pengaturan akun -->
        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-12">
          
          <!-- Ringkasan akun -->
          <aside class="lg:sticky lg:top-24 lg:col-span-4">
            <div class="overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] shadow-[0_4px_24px_rgba(43,36,30,0.03)]">
              <div class="h-24 w-full bg-gradient-to-br from-[#FDF2F0] via-[#FCF5C7]/70 to-[#F7F5FD]" />

              <div class="px-6 pb-7 text-center">
                <div class="-mt-12 mb-4 inline-flex h-24 w-24 items-center justify-center rounded-full border-2 border-[#D48C7E] bg-[#FFFDFB] p-1 shadow-sm">
                  <img
                    v-if="page.props.auth?.user?.profile_picture_url"
                    :src="page.props.auth.user.profile_picture_url"
                    :alt="`Foto profil ${userDisplayName}`"
                    class="h-full w-full rounded-full object-cover"
                  >
                  <span
                    v-else
                    class="flex h-full w-full items-center justify-center rounded-full bg-[#FDF2F0] text-3xl font-medium text-[#C85A4A]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    {{ userDisplayName.charAt(0).toUpperCase() }}
                  </span>
                </div>

                <h2
                  class="text-2xl font-medium text-[#2B241E]"
                  style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                  {{ userDisplayName }}
                </h2>
                <p v-if="page.props.auth?.user?.email" class="mt-1 truncate text-xs text-[#8C7F72]">
                  {{ page.props.auth.user.email }}
                </p>

                <div class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3.5 py-1 text-[11px] font-semibold text-[#9E4234]">
                  <span class="h-1.5 w-1.5 rounded-full bg-[#C85A4A]" />
                  <span>Mahasiswa Aktif</span>
                </div>

                <div class="mt-6 border-t border-[#F2ECE2] pt-5 text-left">
                  <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9A8C7E]">
                    Navigasi Pengaturan
                  </p>
                  <nav class="flex flex-col gap-1.5 text-xs font-medium text-[#6B6054]">
                    <a href="#informasi-profil" class="flex items-center justify-between rounded-xl px-3 py-2 transition-colors hover:bg-[#FAF6F0] hover:text-[#2B241E]">
                      <span>Identitas &amp; Foto Profil</span>
                      <span class="text-[#C85A4A]">&rarr;</span>
                    </a>
                    <a href="#keamanan-sandi" class="flex items-center justify-between rounded-xl px-3 py-2 transition-colors hover:bg-[#FAF6F0] hover:text-[#2B241E]">
                      <span>Keamanan Kata Sandi</span>
                      <span class="text-[#6E59CF]">&rarr;</span>
                    </a>
                    <a href="#riwayat-game" class="flex items-center justify-between rounded-xl px-3 py-2 transition-colors hover:bg-[#FAF6F0] hover:text-[#2B241E]">
                      <span>Riwayat Permainan</span>
                      <span class="text-[#266B47]">&rarr;</span>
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

          <!-- Formulir akun -->
          <div class="flex flex-col gap-6 lg:col-span-8">
            
            <!-- Informasi profil -->
            <section
              id="informasi-profil"
              class="scroll-mt-24 rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8"
            >
              <div class="mb-6 flex items-center justify-between border-b border-[#F2ECE2] pb-3.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8C7F72]">
                  <span class="h-2 w-2 rounded-full bg-[#E07A6B]" />
                  <span>Identitas &amp; Informasi Dasar</span>
                </div>
                <span class="text-[11px] font-medium text-[#A89B8C]">01</span>
              </div>
              <UpdateProfileInformationForm
                :must-verify-email="mustVerifyEmail"
                :status="status"
              />
            </section>

            <!-- Keamanan akun -->
            <section
              id="keamanan-sandi"
              class="scroll-mt-24 rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8"
            >
              <div class="mb-6 flex items-center justify-between border-b border-[#F2ECE2] pb-3.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8C7F72]">
                  <span class="h-2 w-2 rounded-full bg-[#6E59CF]" />
                  <span>Keamanan &amp; Kata Sandi</span>
                </div>
                <span class="text-[11px] font-medium text-[#A89B8C]">02</span>
              </div>
              <UpdatePasswordForm class="max-w-xl" />
            </section>

            <!-- Riwayat permainan -->
            <section
              id="riwayat-game"
              class="scroll-mt-24 rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.03)] sm:p-8"
            >
              <div class="mb-6 flex items-center justify-between border-b border-[#F2ECE2] pb-3.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#8C7F72]">
                  <span class="h-2 w-2 rounded-full bg-[#266B47]" />
                  <span>Riwayat Permainan</span>
                </div>
                <span class="text-[11px] font-medium text-[#A89B8C]">03</span>
              </div>

              <div class="mb-5 flex flex-wrap items-end justify-between gap-3 border-b border-[#F2ECE2] pb-4">
                <div>
                  <h2
                    class="text-2xl font-normal tracking-tight text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                  >
                    Permainan Selesai
                  </h2>
                  <p class="mt-1 text-sm text-[#7A6F64]">
                    Catatan skor, waktu pengerjaan, dan predikat dari sesi yang telah diselesaikan.
                  </p>
                </div>
                <span class="rounded-full border border-[#E5DDD0] bg-[#FAF6F0] px-3 py-1 text-xs font-semibold text-[#6B6054]">
                  {{ gameHistory?.total ?? 0 }} permainan
                </span>
              </div>

              <div v-if="gameHistory?.data?.length" class="divide-y divide-[#F2ECE2]">
                <article
                  v-for="attempt in gameHistory.data"
                  :key="attempt.id"
                  class="flex flex-col gap-3 py-4 first:pt-1 last:pb-1 sm:flex-row sm:items-center sm:justify-between"
                >
                  <div>
                    <h3
                      class="text-base font-medium text-[#2B241E]"
                      style="font-family: 'Playfair Display', 'Georgia', serif;"
                    >
                      {{ attempt.mode_label }} &middot; Level {{ attempt.level }}
                    </h3>
                    <p class="mt-1 text-xs text-[#7A6F64]">
                      Mulai: {{ attempt.started_at }}
                    </p>
                  </div>

                  <div class="flex flex-wrap items-center gap-2.5 text-xs">
                    <span class="rounded-full border border-[#E5DDD0] bg-[#FAF6F0] px-3 py-1.5 font-medium text-[#6B6054]">
                      Durasi {{ formatDuration(attempt.duration_seconds) }}
                    </span>
                    <span class="rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3 py-1.5 font-semibold text-[#9E4234]">
                      {{ attempt.points }} PTS
                    </span>
                    <span
                      :class="[
                        'px-2 text-xl font-black italic',
                        ratingColors[attempt.rating] || ratingColors.D,
                      ]"
                      style="font-family: 'Playfair Display', 'Georgia', serif;"
                    >
                      {{ attempt.rating }}
                    </span>
                  </div>
                </article>
              </div>

              <p v-else class="rounded-2xl border border-[#F2ECE2] bg-[#FAF6F0] px-4 py-8 text-center text-sm text-[#7A6F64]">
                Belum ada permainan yang selesai.
              </p>

              <nav
                v-if="gameHistory?.last_page > 1"
                aria-label="Navigasi riwayat permainan"
                class="mt-5 flex items-center justify-between border-t border-[#F2ECE2] pt-4"
              >
                <Link
                  v-if="gameHistory.prev_page_url"
                  :href="gameHistory.prev_page_url"
                  preserve-scroll
                  class="rounded-full border border-[#E5DDD0] px-4 py-2 text-xs font-semibold text-[#6B6054] transition-colors hover:bg-[#FAF6F0] hover:text-[#2B241E]"
                >
                  &larr; Sebelumnya
                </Link>
                <span v-else class="px-4 py-2 text-xs text-[#B5A898]">&larr; Sebelumnya</span>

                <span class="text-xs text-[#8C7F72]">
                  Halaman {{ gameHistory.current_page }} dari {{ gameHistory.last_page }}
                </span>

                <Link
                  v-if="gameHistory.next_page_url"
                  :href="gameHistory.next_page_url"
                  preserve-scroll
                  class="rounded-full border border-[#E5DDD0] px-4 py-2 text-xs font-semibold text-[#6B6054] transition-colors hover:bg-[#FAF6F0] hover:text-[#2B241E]"
                >
                  Berikutnya &rarr;
                </Link>
                <span v-else class="px-4 py-2 text-xs text-[#B5A898]">Berikutnya &rarr;</span>
              </nav>
            </section>

            <!-- Penghapusan akun -->
            <section
              id="hapus-akun"
              class="scroll-mt-24 rounded-[28px] border border-[#ECCDC4] bg-[#FDF9F8] p-6 shadow-[0_4px_24px_rgba(43,36,30,0.02)] sm:p-8"
            >
              <div class="mb-6 flex items-center justify-between border-b border-[#F3E2DD] pb-3.5">
                <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#B55445]">
                  <span class="h-2 w-2 rounded-full bg-[#C85A4A]" />
                  <span>Zona Berbahaya</span>
                </div>
                <span class="text-[11px] font-medium text-[#C85A4A]">04</span>
              </div>
              <DeleteUserForm class="max-w-xl" />
            </section>

          </div>

        </div>
      </main>
    </div>
  </App>
</template>