<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
    profile_picture: null,
});

function selectProfilePicture(event) {
    form.profile_picture = event.target.files[0] ?? null;
}

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Daftar | Clinicore" />

        <div
            class="text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
            style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
        >
            <!-- Header Editorial -->
            <div class="mb-7 border-b border-[#F2ECE2] pb-5">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9E4234]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#E07A6B]" />
                    <span>Bergabung dengan Clinicore</span>
                </div>

                <h1
                    class="mt-3 text-3xl font-normal tracking-tight text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                    Buat Akun Pemain
                </h1>
                <p class="mt-1.5 text-sm leading-6 text-[#7A6F64]">
                    Simpan identitas dan progress evaluasi anatomi Anda.
                </p>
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
                        minlength="3"
                        maxlength="32"
                        autocomplete="username"
                        placeholder="Masukkan username pemain"
                    />

                    <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.username" />
                </div>

                <!-- Email -->
                <div>
                    <InputLabel
                        for="email"
                        value="Email"
                        class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                    />

                    <TextInput
                        id="email"
                        type="email"
                        class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] placeholder-[#A89B8C] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                        v-model="form.email"
                        required
                        autocomplete="email"
                        placeholder="nama@universitas.ac.id"
                    />

                    <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.email" />
                </div>

                <!-- Foto Profil -->
                <div>
                    <InputLabel
                        for="profile_picture"
                        value="Foto Profil (opsional)"
                        class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                    />
                    <input
                        id="profile_picture"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-2 block w-full cursor-pointer rounded-2xl border border-[#E5DDD0] bg-[#FAF6F0]/70 px-3.5 py-2.5 text-xs text-[#6B6054] transition-colors file:me-3.5 file:cursor-pointer file:rounded-full file:border file:border-[#ECCDC4] file:bg-[#FDF2F0] file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-[#9E4234] hover:border-[#ECCDC4] hover:file:bg-[#F9E3DE]"
                        @change="selectProfilePicture"
                    />
                    <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.profile_picture" />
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
                        autocomplete="new-password"
                    />

                    <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.password" />
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <InputLabel
                        for="password_confirmation"
                        value="Konfirmasi Password"
                        class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                    />

                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                    />

                    <InputError
                        class="mt-1.5 !text-xs !text-[#C85A4A]"
                        :message="form.errors.password_confirmation"
                    />
                </div>

                <!-- Footer Aksi -->
                <div class="mt-7 flex flex-wrap items-center justify-between gap-4 border-t border-[#F2ECE2] pt-5">
                    <Link
                        :href="route('login')"
                        class="text-xs font-semibold text-[#7A6F64] underline decoration-[#DFD5C7] underline-offset-4 transition-colors hover:text-[#C85A4A]"
                    >
                        Sudah punya akun? Masuk
                    </Link>

                    <PrimaryButton
                        class="justify-center !rounded-full !border-0 !bg-[#2B241E] !px-7 !py-3 !text-xs !font-semibold !normal-case !tracking-normal !text-[#FFFDFB] !shadow-[0_6px_16px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:!bg-[#C85A4A] focus:!ring-[#E07A6B]"
                        :class="{ 'opacity-50': form.processing }"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Membuat akun…' : 'Daftar Sekarang' }}
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </GuestLayout>
</template>