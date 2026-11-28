<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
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
                Ubah Password
            </h2>

            <p class="mt-1 text-sm text-[#7A6F64]">
                Gunakan password yang kuat untuk menjaga keamanan akun Anda.
            </p>
        </header>

        <form @submit.prevent="updatePassword" class="mt-6 grid gap-5">
            <div>
                <InputLabel
                    for="current_password"
                    value="Password saat ini"
                    class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                />

                <TextInput
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                    autocomplete="current-password"
                />

                <InputError
                    :message="form.errors.current_password"
                    class="mt-1.5 !text-xs !text-[#C85A4A]"
                />
            </div>

            <div>
                <InputLabel
                    for="password"
                    value="Password baru"
                    class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                />

                <TextInput
                    id="password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                    autocomplete="new-password"
                />

                <InputError :message="form.errors.password" class="mt-1.5 !text-xs !text-[#C85A4A]" />
            </div>

            <div>
                <InputLabel
                    for="password_confirmation"
                    value="Konfirmasi password baru"
                    class="!text-xs !font-bold !uppercase !tracking-[0.14em] !text-[#6B6054]"
                />

                <TextInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="mt-2 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                    autocomplete="new-password"
                />

                <InputError
                    :message="form.errors.password_confirmation"
                    class="mt-1.5 !text-xs !text-[#C85A4A]"
                />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <PrimaryButton
                    :disabled="form.processing"
                    class="!rounded-full !border-0 !bg-[#2B241E] !px-7 !py-3 !text-xs !font-semibold !normal-case !tracking-normal !text-[#FFFDFB] !shadow-[0_6px_16px_rgba(43,36,30,0.12)] transition-all duration-200 hover:-translate-y-0.5 hover:!bg-[#C85A4A] focus:!ring-[#E07A6B]"
                    :class="{ 'opacity-50': form.processing }"
                >
                    Simpan password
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
                        Password berhasil diperbarui.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>