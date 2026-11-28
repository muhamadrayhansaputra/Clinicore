<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Masuk" />

        <div
            class="text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
            style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
        >
            <!-- Header Editorial -->
            <div class="mb-7 border-b border-[#F2ECE2] pb-5">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9E4234]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
                    <span>Selamat Datang Kembali</span>
                </div>

                <h1
                    class="mt-3 text-3xl font-normal tracking-tight text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                    Masuk ke Akun Anda
                </h1>
                <p class="mt-1.5 text-sm leading-6 text-[#7A6F64]">
                    Gunakan username dan password Clinicore untuk melanjutkan belajar.
                </p>
            </div>

            <!-- Notifikasi Status -->
            <div
                v-if="status"
                class="mb-5 rounded-2xl border border-[#B6D4C3] bg-[#EAF4EE] px-4 py-3 text-sm font-medium leading-6 text-[#264D38]"
            >
                {{ status }}
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <!-- Username -->
                <div>
                    <InputLabel
                        for="username"
                        value="Username"
                        class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                    />

                    <TextInput
                        id="username"
                        type="text"
                        class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] placeholder-[#A89B8C] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                        v-model="form.username"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Username atau email"
                    />

                    <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.username" />
                </div>

                <!-- Password -->
                <div>
                    <InputLabel
                        for="password"
                        value="Password"
                        class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                    />

                    <TextInput
                        id="password"
                        type="password"
                        class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                    />

                    <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.password" />
                </div>

                <!-- Ingat Saya & Lupa Password -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <label class="inline-flex cursor-pointer items-center gap-2.5">
                        <Checkbox
                            name="remember"
                            v-model:checked="form.remember"
                            class="!rounded !border-[#D4C8B8] !text-[#C85A4A] focus:!ring-[#E07A6B]/30"
                        />
                        <span class="text-xs font-medium text-[#6B6054]">Ingat saya</span>
                    </label>
                    <!-- <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-xs font-semibold text-[#C85A4A] transition hover:text-[#9E4234]"
                    >
                        Lupa password?
                    </Link> -->
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <PrimaryButton
                        class="w-full justify-center !rounded-full !border-0 !bg-[#2B241E] !px-7 !py-3.5 !text-xs !font-semibold !normal-case !tracking-normal !text-[#FFFDFB] !shadow-[0_6px_16px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:!bg-[#C85A4A] focus:!ring-[#E07A6B]"
                        :class="{ 'opacity-50': form.processing }"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Memeriksa akun…' : 'Masuk' }}
                    </PrimaryButton>
                </div>
            </form>

            <!-- Tautan Daftar -->
            <p class="mt-6 border-t border-[#F2ECE2] pt-5 text-center text-xs text-[#7A6F64]">
                Belum punya akun?
                <Link
                    :href="route('register')"
                    class="font-semibold text-[#C85A4A] underline decoration-[#ECCDC4] underline-offset-4 transition-colors hover:text-[#9E4234]"
                >
                    Daftar sekarang
                </Link>
            </p>
        </div>
    </GuestLayout>
</template>