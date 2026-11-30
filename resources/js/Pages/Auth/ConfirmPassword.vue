<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Konfirmasi Password Keamanan" />

        <div class="mb-5">
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Konfirmasi Akses Aman</h2>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                Ini adalah area sensitif sistem pergudangan. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.
            </p>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <InputLabel for="password" value="Kata Sandi" class="!text-slate-700 !font-semibold text-xs" />
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1.5 block w-full !bg-white/85 !border-sky-200 !text-slate-900 placeholder-slate-400 focus:!border-sky-400/60 focus:!ring-sky-400"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    autofocus
                    placeholder="Masukkan password Anda"
                />
                <InputError class="mt-1.5" :message="form.errors.password" />
            </div>

            <div class="pt-2 flex justify-end">
                <PrimaryButton
                    class="!bg-gradient-to-r !from-sky-500 !to-blue-600 hover:!from-sky-600 hover:!to-blue-700 !text-white !font-bold !py-2 !px-5 !rounded-lg !border-0 shadow-lg shadow-[#5E81AC]/25"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Konfirmasi Password
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>