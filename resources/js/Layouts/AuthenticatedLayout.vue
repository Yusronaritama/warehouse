<script setup>
import { ref, watch } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import LoginOpeningOverlay from '@/Components/Warehouse/LoginOpeningOverlay.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const showingAccountSheet = ref(false);
const showLoginOpening = ref(Boolean(page.props.flash?.login_opening));

watch(
    () => page.props.flash?.login_opening,
    (val) => {
        if (val) {
            showLoginOpening.value = true;
        }
    }
);
</script>

<template>
    <div class="relative min-h-screen bg-gradient-to-br from-sky-100 via-blue-50 to-amber-100 text-slate-800 flex flex-col font-sans selection:bg-sky-500 selection:text-white overflow-x-hidden">
        <!-- Ambient Blue & Yellow Glass Orbs -->
        <div class="fixed -top-32 -left-32 w-[28rem] h-[28rem] rounded-full bg-sky-300/30 blur-3xl pointer-events-none z-0"></div>
        <div class="fixed top-1/3 -right-32 w-[26rem] h-[26rem] rounded-full bg-amber-300/30 blur-3xl pointer-events-none z-0"></div>
        <div class="fixed -bottom-32 left-1/3 w-[24rem] h-[24rem] rounded-full bg-blue-300/20 blur-3xl pointer-events-none z-0"></div>

        <!-- Opening Screen Setelah Login Berhasil -->
        <LoginOpeningOverlay
            v-if="showLoginOpening"
            :show="showLoginOpening"
            :user-name="$page.props.auth?.user?.name || 'Operator'"
            :facility-name="$page.props.facility?.name || 'WH-KRWNG Barat'"
            @done="showLoginOpening = false"
        />

        <!-- Top Warehouse Navigation Bar (Light Glassmorphism) -->
        <header class="border-b border-white/80 bg-white/70 sticky top-0 z-40 backdrop-blur-xl shadow-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Brand & Facility Selector -->
                    <div class="flex items-center gap-4 sm:gap-6">
                        <Link :href="route('dashboard')" class="flex items-center gap-2">
                            <ApplicationLogo />
                        </Link>

                        <div class="flex items-center gap-2 pl-3 sm:pl-4 border-l border-slate-200/80 text-xs">
                            <span class="inline-flex items-center gap-1.5 px-2 sm:px-2.5 py-1 rounded-full bg-sky-500/10 text-sky-700 border border-sky-300/60 font-semibold text-[11px] sm:text-xs">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                {{ $page.props.facility?.name || 'WH-KRWNG Barat' }}
                            </span>
                            <span class="hidden sm:inline text-slate-600">
                                Kapasitas Rak:
                                <span class="font-mono font-bold" :class="($page.props.facility?.actualRackCapacity || 0) > 0 ? 'text-sky-700' : 'text-slate-800'">
                                    {{ $page.props.facility?.actualRackCapacity ?? 0 }}%
                                </span>
                            </span>
                        </div>
                    </div>

                    <!-- Main Navigation Links (Desktop) -->
                    <nav class="hidden md:flex items-center gap-1.5" aria-label="Navigasi Desktop">
                        <Link
                            :href="route('dashboard')"
                            class="px-3.5 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-2"
                            :class="route().current('dashboard') ? 'bg-white/90 text-sky-700 border border-sky-200 shadow-xs font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                        >
                            <svg class="w-4 h-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                            Inventory Overview
                        </Link>

                        <Link
                            :href="route('barcodes.index')"
                            class="px-3.5 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-2"
                            :class="route().current('barcodes.index') ? 'bg-white/90 text-sky-700 border border-sky-200 shadow-xs font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                        >
                            <svg class="w-4 h-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            Barcode &amp; QR Rak
                        </Link>

                        <Link
                            :href="route('logs.index')"
                            class="px-3.5 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-2"
                            :class="route().current('logs.index') ? 'bg-white/90 text-sky-700 border border-sky-200 shadow-xs font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'"
                        >
                            <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Log Aktivitas Sistem
                        </Link>
                    </nav>

                    <!-- Desktop User Menu -->
                    <div class="hidden sm:flex items-center gap-3">
                        <div class="relative">
                            <Dropdown align="right" width="48" content-classes="py-1 bg-white/95 backdrop-blur-xl border border-sky-100 shadow-xl">
                                <template #trigger>
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-lg border border-white/80 bg-white/75 text-sm font-medium text-slate-800 hover:bg-white focus:outline-none transition-colors shadow-xs"
                                    >
                                        <div class="h-6 w-6 rounded-full bg-gradient-to-br from-sky-500 to-amber-400 text-white flex items-center justify-center font-bold text-xs uppercase shadow-xs">
                                            {{ $page.props.auth.user.name.charAt(0) }}
                                        </div>
                                        <span>{{ $page.props.auth.user.name }}</span>
                                        <svg class="h-4 w-4 text-slate-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                                        Role:
                                        <span class="font-semibold" :class="$page.props.auth?.isGuest ? 'text-amber-700' : 'text-sky-700'">
                                            {{ $page.props.auth?.isGuest ? 'Guest (View-Only)' : 'Warehouse Supervisor' }}
                                        </span>
                                    </div>
                                    <DropdownLink v-if="!$page.props.auth?.isGuest" :href="route('profile.edit')">
                                        Profile Settings
                                    </DropdownLink>
                                    <DropdownLink :href="route('logout')" method="post" as="button" class="!text-rose-600 hover:!bg-rose-50">
                                        {{ $page.props.auth?.isGuest ? 'Keluar Mode Tamu' : 'Log Out' }}
                                    </DropdownLink>
                                </template>
                            </Dropdown>
                        </div>
                    </div>

                    <!-- Mobile Top Quick Avatar (Opens Account Sheet) -->
                    <div class="flex items-center sm:hidden">
                        <button
                            type="button"
                            @click="showingAccountSheet = !showingAccountSheet"
                            class="flex items-center gap-2 p-1.5 rounded-lg bg-white/80 border border-white text-slate-800 shadow-xs"
                            aria-label="Menu Akun Petugas"
                        >
                            <div class="h-7 w-7 rounded-full bg-gradient-to-br from-sky-500 to-amber-400 text-white flex items-center justify-center font-bold text-xs uppercase">
                                {{ $page.props.auth.user.name.charAt(0) }}
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Optional Header Slot -->
        <header v-if="$slots.header" class="relative z-10 border-b border-white/70 bg-white/50 backdrop-blur-md">
            <div class="max-w-7xl mx-auto py-3.5 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Main Content Area with Bottom Padding for Mobile Nav -->
        <main class="relative z-10 flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-28 sm:pb-6 page-content-enter">
            <!-- Guest View-Only Banner -->
            <div
                v-if="$page.props.auth?.isGuest"
                class="mb-5 p-3.5 sm:px-5 rounded-xl bg-amber-400/20 backdrop-blur-xl border border-amber-400/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs"
            >
                <div class="flex items-center gap-2.5 text-xs sm:text-sm text-amber-950">
                    <span class="px-2 py-0.5 rounded-md bg-amber-500 text-white font-mono text-[11px] font-bold shrink-0">
                        VIEW-ONLY
                    </span>
                    <span>
                        Anda masuk sebagai <strong>Tamu (Guest)</strong>. Seluruh fitur Tambah, Edit, Mutasi Stok, dan Hapus dinonaktifkan.
                    </span>
                </div>
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="px-3.5 py-1.5 rounded-lg bg-white/90 hover:bg-white border border-amber-400 text-xs font-bold text-amber-900 shadow-xs shrink-0 self-start sm:self-auto"
                >
                    Keluar &amp; Login Akun
                </Link>
            </div>

            <slot />
        </main>

        <!-- System Footer (Light Glass) -->
        <footer class="relative z-10 border-t border-white/80 py-4 bg-white/65 backdrop-blur-xl text-center text-xs text-slate-600 mb-16 sm:mb-0">
            <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-2 gap-y-1">
                    <span>&copy; {{ new Date().getFullYear() }} <strong class="text-slate-900">Hols</strong> &times; <strong class="text-sky-700">WAREFIVE</strong>. All rights reserved.</span>
                    <span class="text-slate-400">&bull;</span>
                    <span>Made by <span class="text-slate-800 font-semibold">Creactivities</span></span>
                </div>
                <div class="flex items-center gap-4">
                    <span>Database: Connected</span>
                    <span>Scanner: Ready (HID/USB)</span>
                    <span class="text-sky-700 font-mono font-semibold">NODE-01</span>
                </div>
            </div>
        </footer>

        <!-- MOBILE NATIVE BOTTOM NAVIGATION BAR (Light Glass Floating Bar) -->
        <nav
            class="sm:hidden fixed bottom-3 inset-x-4 z-30 bg-white/85 border border-white rounded-2xl backdrop-blur-xl px-3 py-2 flex items-center justify-around shadow-xl shadow-sky-900/10"
            role="navigation"
            aria-label="Navigasi Aplikasi Mobile"
        >
            <!-- 1. Dashboard -->
            <Link
                :href="route('dashboard')"
                class="flex flex-col items-center justify-center min-w-[56px] min-h-[44px] py-1 px-1.5 rounded-xl transition-colors"
                :class="route().current('dashboard') ? 'text-sky-700 font-semibold bg-sky-500/10' : 'text-slate-500 hover:text-slate-900'"
            >
                <svg class="w-5 h-5 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span class="text-[10px]">Dashboard</span>
            </Link>

            <!-- 2. Barcodes -->
            <Link
                :href="route('barcodes.index')"
                class="flex flex-col items-center justify-center min-w-[56px] min-h-[44px] py-1 px-1.5 rounded-xl transition-colors"
                :class="route().current('barcodes.index') ? 'text-sky-700 font-semibold bg-sky-500/10' : 'text-slate-500 hover:text-slate-900'"
            >
                <svg class="w-5 h-5 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                <span class="text-[10px]">Scan Rak</span>
            </Link>

            <!-- 3. Logs -->
            <Link
                :href="route('logs.index')"
                class="flex flex-col items-center justify-center min-w-[56px] min-h-[44px] py-1 px-1.5 rounded-xl transition-colors"
                :class="route().current('logs.index') ? 'text-sky-700 font-semibold bg-sky-500/10' : 'text-slate-500 hover:text-slate-900'"
            >
                <svg class="w-5 h-5 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-[10px]">Aktivitas</span>
            </Link>
        </nav>

        <!-- MOBILE ACCOUNT SHEET -->
        <div
            v-if="showingAccountSheet"
            class="sm:hidden fixed inset-0 z-[80] flex items-end justify-center bg-slate-900/35 backdrop-blur-xs"
            @click.self="showingAccountSheet = false"
        >
            <div class="w-full max-w-md bg-white/95 backdrop-blur-xl border-t border-white rounded-t-2xl p-5 pb-[max(1.5rem,env(safe-area-inset-bottom))] shadow-2xl space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200/80">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-sky-500 to-amber-400 text-white flex items-center justify-center font-bold text-sm uppercase shadow-xs">
                            {{ $page.props.auth.user.name.charAt(0) }}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900">{{ $page.props.auth.user.name }}</div>
                            <div class="text-xs text-slate-500">{{ $page.props.auth.user.email }}</div>
                            <div class="text-[11px] font-semibold mt-0.5" :class="$page.props.auth?.isGuest ? 'text-amber-700' : 'text-sky-700'">
                                Role: {{ $page.props.auth?.isGuest ? 'Guest (View-Only)' : 'Warehouse Supervisor' }}
                            </div>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="showingAccountSheet = false"
                        class="p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100"
                        aria-label="Tutup Menu Akun"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="space-y-2">
                    <Link
                        v-if="!$page.props.auth?.isGuest"
                        :href="route('profile.edit')"
                        @click="showingAccountSheet = false"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl bg-sky-50/80 border border-sky-200/80 text-sm font-semibold text-slate-800 hover:bg-sky-100/80 transition-colors"
                    >
                        <svg class="w-4 h-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profile Settings
                    </Link>

                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        @click="showingAccountSheet = false"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-sm font-semibold text-rose-700 hover:bg-rose-100 transition-colors text-left"
                    >
                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        {{ $page.props.auth?.isGuest ? 'Keluar Mode Tamu' : 'Log Out' }}
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes pageContentEnter {
    0% {
        opacity: 0;
        transform: translateY(18px) scale(0.975);
        filter: blur(6px);
    }
    60% {
        opacity: 0.92;
        transform: translateY(-2px) scale(1.003);
        filter: blur(1px);
    }
    100% {
        opacity: 1;
        transform: none;
        filter: none;
    }
}

.page-content-enter {
    animation: pageContentEnter 0.48s cubic-bezier(0.22, 1, 0.36, 1);
}

@media (prefers-reduced-motion: reduce) {
    .page-content-enter {
        animation: none;
    }
}
</style>
