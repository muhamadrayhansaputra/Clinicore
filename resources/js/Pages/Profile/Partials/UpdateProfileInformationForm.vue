<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    username: user.username ?? '',
    email: user.email,
    profile_picture: null,
});

function selectProfilePicture(event) {
    form.profile_picture = event.target.files[0] ?? null;
}

function updateProfile() {
    if (form.profile_picture) {
        form.transform((data) => ({
            ...data,
            _method: 'patch',
        })).post(route('profile.update'), {
            preserveScroll: true,
        });

        return;
    }

    form.patch(route('profile.update'), {
        preserveScroll: true,
    });
}
</script>

<template>
    <section
        class="text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
        style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
        <header class="border-b border-[#F2ECE2] pb-4">
            <h2
                class="text-2xl font-normal tracking-tight text-[#2B241E]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
                Informasi Profil
            </h2>

            <p class="mt-1 text-sm text-[#7A6F64]">
                Perbarui username, email, dan foto profil yang tampil di permainan.
            </p>
        </header>

        <form
            @submit.prevent="updateProfile"
            class="mt-6 grid gap-5"
        >
            <div>
                <InputLabel
                    for="username"
                    value="Username"
                    class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                />

                <TextInput
                    id="username"
                    type="text"
                    class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                    v-model="form.username"
                    required
                    autofocus
                    minlength="3"
                    maxlength="32"
                    autocomplete="username"
                />

                <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.username" />
            </div>

            <div>
                <InputLabel
                    for="email"
                    value="Email"
                    class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                    v-model="form.email"
                    required
                    autocomplete="email"
                />

                <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel
                    for="profile_picture"
                    value="Foto profil"
                    class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                />
                <div v-if="user.profile_picture_url" class="mt-3 flex items-center gap-3">
                    <img
                        :src="user.profile_picture_url"
                        alt="Foto profil saat ini"
                        class="h-16 w-16 rounded-full border-2 border-[#ECCDC4] object-cover shadow-2xs"
                    />
                    <span class="text-xs text-[#7A6F64]">Foto profil aktif saat ini</span>
                </div>
                <input
                    id="profile_picture"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="mt-2.5 block w-full cursor-pointer rounded-2xl border border-[#E5DDD0] bg-[#FAF6F0]/70 px-3.5 py-2.5 text-xs text-[#6B6054] transition-colors file:me-3.5 file:cursor-pointer file:rounded-full file:border file:border-[#ECCDC4] file:bg-[#FDF2F0] file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-[#9E4234] hover:border-[#ECCDC4] hover:file:bg-[#F9E3DE]"
                    @change="selectProfilePicture"
                />
                <InputError class="mt-1.5 !text-xs !text-[#C85A4A]" :message="form.errors.profile_picture" />
            </div>

            <div
                v-if="mustVerifyEmail && user.email_verified_at === null"
                class="rounded-2xl border border-[#ECCDC4] bg-[#FDF2F0]/70 p-4"
            >
                <p class="text-xs leading-5 text-[#6B6054]">
                    Email Anda belum terverifikasi.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="font-semibold text-[#C85A4A] underline decoration-[#ECCDC4] underline-offset-4 hover:text-[#9E4234] focus:outline-none"
                    >
                        Kirim ulang email verifikasi.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-xs font-semibold text-[#2E7D5B]"
                >
                    Tautan verifikasi baru telah dikirim ke email Anda.
                </div>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <PrimaryButton
                    :disabled="form.processing"
                    class="!rounded-full !border-0 !bg-[#2B241E] !px-7 !py-3 !text-xs !font-semibold !normal-case !tracking-normal !text-[#FFFDFB] !shadow-[0_6px_16px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:!bg-[#C85A4A] focus:!ring-[#E07A6B]"
                    :class="{ 'opacity-50': form.processing }"
                >
                    Simpan profil
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-xs font-semibold text-[#2E7D5B]"
                    >
                        Profil berhasil disimpan.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>