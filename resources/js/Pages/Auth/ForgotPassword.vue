<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Lupa password | Clinicore" />

        <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-600">Bantuan akun</p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Atur ulang password</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.
            </p>
        </div>

        <div
            v-if="status"
            class="mb-5 rounded-xl border border-teal-100 bg-teal-50 px-4 py-3 text-sm font-medium leading-6 text-teal-800"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-2 block w-full px-4 py-3"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="email"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-6">
                <PrimaryButton class="w-full justify-center" :disabled="form.processing">
                    {{ form.processing ? 'Mengirim tautan…' : 'Kirim tautan reset' }}
                </PrimaryButton>
            </div>
        </form>

        <Link :href="route('login')" class="mt-5 block text-center text-sm font-semibold text-teal-700 hover:text-teal-800">
            Kembali ke halaman masuk
        </Link>
    </GuestLayout>
</template>
