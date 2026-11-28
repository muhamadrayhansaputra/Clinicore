<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-[#FBF8F3] px-4 py-10 text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E] sm:px-6"
        style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
        <!-- Dekorasi Cahaya Lembut Hangat -->
        <div class="pointer-events-none absolute -left-24 top-16 h-72 w-72 rounded-full bg-[#E07A6B]/10 blur-3xl" />
        <div class="pointer-events-none absolute -right-20 bottom-10 h-80 w-80 rounded-full bg-[#D8C7B4]/25 blur-3xl" />

        <div class="relative z-10 w-full max-w-md">
            <!-- Logo Editorial Clinicore -->
            <Link href="/" class="group mb-7 flex items-center justify-center gap-2.5">
                <span
                    class="flex h-11 w-11 items-center justify-center rounded-2xl border border-[#ECCDC4] bg-[#FDF2F0] text-xl font-semibold text-[#C85A4A] shadow-2xs transition-transform duration-200 group-hover:scale-105"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                    C
                </span>
                <span
                    class="flex items-start text-2xl font-normal tracking-tight text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                    Clinicore
                    <span class="ml-0.5 mt-0.5 text-xs font-bold text-[#E07A6B]">✦</span>
                </span>
            </Link>

            <!-- Kartu Konten Utama -->
            <div class="overflow-hidden rounded-[28px] border border-[#EAE2D6] bg-[#FFFDFB] p-6 shadow-[0_12px_32px_rgba(43,36,30,0.06)] sm:p-8">
                <slot />
            </div>

            <!-- Tautan Kembali -->
            <p class="mt-6 text-center text-xs text-[#7A6F64]">
                <Link
                    href="/"
                    class="font-semibold text-[#6B6054] underline decoration-[#DFD5C7] underline-offset-4 transition-colors hover:text-[#C85A4A]"
                >
                    &larr; Kembali ke beranda
                </Link>
            </p>
        </div>
    </div>
</template>