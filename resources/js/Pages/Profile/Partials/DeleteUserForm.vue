<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section
        class="grid gap-5 text-[#2B241E] selection:bg-[#E07A6B]/20 selection:text-[#2B241E]"
        style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
    >
        <header class="border-b border-[#F2ECE2] pb-4">
            <h2
                class="text-2xl font-normal tracking-tight text-[#B83A2D]"
                style="font-family: 'Playfair Display', 'Georgia', serif;"
            >
                Hapus Akun
            </h2>

            <p class="mt-1 text-sm text-[#7A6F64]">
                Akun dan seluruh progress permainan akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
            </p>
        </header>

        <div>
            <DangerButton
                @click="confirmUserDeletion"
                class="!rounded-full !border !border-[#ECCDC4] !bg-[#FDF2F0] !px-6 !py-3 !text-xs !font-semibold !normal-case !tracking-normal !text-[#B83A2D] !shadow-none transition-all duration-200 hover:!border-[#D88274] hover:!bg-[#C85A4A] hover:!text-[#FFFDFB] focus:!ring-[#E07A6B]"
            >
                Hapus akun
            </DangerButton>
        </div>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div
                class="bg-[#FFFDFB] p-6 text-[#2B241E] sm:p-8"
                style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;"
            >
                <div class="inline-flex items-center gap-2 rounded-full border border-[#ECCDC4] bg-[#FDF2F0] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9E4234]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#C85A4A]" />
                    <span>Konfirmasi Permanen</span>
                </div>

                <h2
                    class="mt-3 text-2xl font-normal tracking-tight text-[#2B241E]"
                    style="font-family: 'Playfair Display', 'Georgia', serif;"
                >
                    Yakin ingin menghapus akun?
                </h2>

                <p class="mt-2 text-sm leading-6 text-[#7A6F64]">
                    Masukkan password untuk mengonfirmasi penghapusan akun beserta seluruh progress permainan.
                </p>

                <div class="mt-6">
                    <InputLabel
                        for="password"
                        value="Password"
                        class="sr-only"
                    />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-full !rounded-2xl !border-[#E5DDD0] !bg-[#FAF6F0]/70 px-4 py-3 text-sm !text-[#2B241E] placeholder-[#A89B8C] !shadow-none focus:!border-[#E07A6B] focus:!bg-[#FFFDFB] focus:!ring-[#E07A6B]/25"
                        placeholder="Password saat ini"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-1.5 !text-xs !text-[#C85A4A]" />
                </div>

                <div class="mt-7 flex items-center justify-end gap-3 border-t border-[#F2ECE2] pt-5">
                    <SecondaryButton
                        @click="closeModal"
                        class="!rounded-full !border-[#E5DDD0] !bg-[#FFFDFB] !px-5 !py-2.5 !text-xs !font-semibold !normal-case !tracking-normal !text-[#6B6054] !shadow-none transition-colors hover:!border-[#D4C8B8] hover:!bg-[#FAF6F0] hover:!text-[#2B241E]"
                    >
                        Batal
                    </SecondaryButton>

                    <DangerButton
                        class="!rounded-full !border-0 !bg-[#B83A2D] !px-6 !py-2.5 !text-xs !font-semibold !normal-case !tracking-normal !text-[#FFFDFB] !shadow-[0_6px_16px_rgba(184,58,45,0.2)] transition-all hover:!bg-[#992D22] focus:!ring-[#E07A6B]"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        Hapus akun
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>