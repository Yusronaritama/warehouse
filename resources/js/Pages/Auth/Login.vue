<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const showPassword = ref(false);

const form = useForm({
    login: '',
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
        <Head title="Masuk Sistem Warehouse" />

        <div class="mb-5">
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Login Petugas Gudang</h2>
            <p class="text-xs text-slate-500 mt-1">Masukkan username dan kata sandi Anda.</p>
        </div>

        <div v-if="status" class="mb-4 text-xs font-medium text-emerald-600 bg-emerald-500/15 border border-emerald-400/50 p-2.5 rounded-lg">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <!-- Username/Login -->
            <div>
                <InputLabel for="login" value="Username Petugas" class="!text-slate-700 !font-semibold text-xs" />

                <TextInput
                    id="login"
                    type="text"
                    class="mt-1.5 block w-full !bg-white/85 !border-sky-200 !text-slate-900 placeholder-slate-400 focus:!border-sky-400/60 focus:!ring-sky-400"
                    v-model="form.login"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username"
                />

                <InputError class="mt-1.5" :message="form.errors.login" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <InputLabel for="password" value="Password" class="!text-slate-700 !font-semibold text-xs" />
                    <Link
                        v-if="canResetPassword !== false"
                        :href="route('password.request')"
                        class="text-xs text-sky-600 hover:text-blue-600 font-medium transition-colors hover:underline"
                    >
                        Lupa Password?
                    </Link>
                </div>

                <div class="relative">
                    <TextInput
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        class="block w-full pr-10 !bg-white/85 !border-sky-200 !text-slate-900 placeholder-slate-400 focus:!border-sky-400/60 focus:!ring-sky-400"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500 hover:text-slate-900 transition-colors focus:outline-none"
                        :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                    >
                        <svg v-if="showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                        <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>

                <InputError class="mt-1.5" :message="form.errors.password" />
            </div>

            <!-- Remember me & Register link -->
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center cursor-pointer">
                    <Checkbox name="remember" v-model:checked="form.remember" class="!bg-white/85 !border-sky-200 !text-sky-600 focus:!ring-sky-400" />
                    <span class="ms-2 text-slate-500">Ingat sesi saya</span>
                </label>

                <Link
                    :href="route('register')"
                    class="text-slate-500 hover:text-sky-700 transition-colors"
                >
                    Belum punya akun? Daftar
                </Link>
            </div>

            <!-- Submit & Guest View-Only -->
            <div class="pt-2 space-y-2.5">
                <PrimaryButton
                    class="w-full justify-center !bg-gradient-to-r !from-sky-500 !to-blue-600 hover:!from-sky-600 hover:!to-blue-700 !text-white !font-bold !py-2.5 !rounded-lg !border-0 shadow-lg shadow-sky-500/25"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Masuk ke Terminal Warehouse
                </PrimaryButton>

                <Link
                    :href="route('login.guest')"
                    method="post"
                    as="button"
                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg bg-amber-400/20 hover:bg-amber-400/35 border border-amber-400/60 text-amber-900 font-semibold text-xs sm:text-sm transition-all active:scale-98"
                >
                    <svg class="w-4 h-4 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Masuk sebagai Tamu (View-Only)
                </Link>
            </div>

            <!-- Bantuan / Quick Links -->
            <div class="pt-3 border-t border-white/80 flex items-center justify-between text-xs text-slate-500">
                <span>Kendala akses akun?</span>
                <Link
                    :href="route('password.request')"
                    class="text-sky-600 hover:text-blue-600 font-medium transition-colors hover:underline flex items-center gap-1"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    Bantuan Reset Password
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>