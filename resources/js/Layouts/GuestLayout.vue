<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="relative flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-sky-100 via-blue-50 to-amber-100 p-6 pb-24 sm:pb-6 text-slate-800 selection:bg-sky-500 selection:text-white overflow-x-hidden"
    >
        <!-- Ambient Glass Orbs -->
        <div class="fixed -top-24 -left-24 w-96 h-96 rounded-full bg-sky-300/35 blur-3xl pointer-events-none"></div>
        <div class="fixed -bottom-24 -right-24 w-96 h-96 rounded-full bg-amber-300/35 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 mb-5 guest-logo-enter">
            <Link href="/" class="flex flex-col items-center gap-1.5">
                <ApplicationLogo />
                <span class="text-xs text-slate-600 tracking-wider uppercase font-semibold">Authorized Warehouse Terminal</span>
            </Link>
        </div>

        <div
            class="relative z-10 w-full overflow-hidden rounded-2xl border border-white/80 bg-white/70 p-7 shadow-xl shadow-sky-900/10 backdrop-blur-xl sm:max-w-md guest-card-enter"
        >
            <slot />
        </div>

        <div class="relative z-10 mt-6 text-center text-xs text-slate-600 mb-6 sm:mb-0 space-y-1">
            <div>Sistem Manajemen Pergudangan WAREFIVE &bull; Fasilitas WH-KRWNG Barat</div>
            <div>
                &copy; {{ new Date().getFullYear() }} <strong class="text-slate-900">Hols</strong> &times; <strong class="text-sky-700">WAREFIVE</strong>
                &bull; Made by <span class="text-slate-800 font-semibold">Creactivities</span>
            </div>
        </div>

        <!-- Mobile Bottom Nav for Guest Pages (Light Glass) -->
        <nav
            class="sm:hidden fixed bottom-3 inset-x-4 z-30 bg-white/80 border border-white/90 rounded-2xl backdrop-blur-xl px-4 py-3 flex items-center justify-between shadow-xl shadow-sky-900/10"
            aria-label="Navigasi Bawah"
        >
            <Link
                href="/"
                class="inline-flex items-center gap-2 text-xs font-semibold text-slate-800 hover:text-sky-700 py-2 px-3.5 rounded-xl bg-white/75 border border-sky-200/80 hover:bg-white transition-colors"
            >
                <svg class="w-4 h-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Beranda
            </Link>

            <span class="text-[11px] text-slate-500 font-mono font-semibold">
                WH-KRWNG Auth
            </span>
        </nav>
    </div>
</template>

<style scoped>
@keyframes guestLogoEnter {
    0% {
        opacity: 0;
        transform: translateY(-12px) scale(0.96);
    }
    100% {
        opacity: 1;
        transform: none;
    }
}

@keyframes guestCardEnter {
    0% {
        opacity: 0;
        transform: translateY(20px) scale(0.975);
        filter: blur(6px);
    }
    65% {
        opacity: 0.94;
        transform: translateY(-2px) scale(1.003);
        filter: blur(1px);
    }
    100% {
        opacity: 1;
        transform: none;
        filter: none;
    }
}

.guest-logo-enter {
    animation: guestLogoEnter 0.42s cubic-bezier(0.22, 1, 0.36, 1);
}

.guest-card-enter {
    animation: guestCardEnter 0.48s cubic-bezier(0.22, 1, 0.36, 1);
}

@media (prefers-reduced-motion: reduce) {
    .guest-logo-enter,
    .guest-card-enter {
        animation: none;
    }
}
</style>
