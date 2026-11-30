<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    canLogin: { type: Boolean, default: false },
    canRegister: { type: Boolean, default: false },
});
</script>

<template>
    <header class="wh-header" role="banner">
        <div class="wh-header-inner">
            <!-- Brand Logo -->
            <a href="/" class="wh-brand" aria-label="Beranda WAREFIVE WMS">
                <span class="wh-brand-icon" aria-hidden="true">
                    <svg class="w-5 h-5 text-sky-600" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 7.5L12 2.5L3 7.5V16.5L12 21.5L21 16.5V7.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 22V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 12L20.5 7.2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 12L3.5 7.2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7.5 4.5L16.5 9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div class="flex flex-col">
                    <span class="wh-brand-name">WAREFIVE<span class="text-sky-600">.</span></span>
                    <span class="wh-brand-sub">ENTERPRISE WMS</span>
                </div>
            </a>

            <!-- Facility Status Pill (Nordic Dim) -->
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/70 backdrop-blur-xl border border-white/80 text-xs text-slate-700 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Fasilitas: <strong class="text-slate-900">WH-KRWNG</strong> <span class="hidden sm:inline">Barat</span></span>
            </div>

            <!-- Desktop Active Actions -->
            <nav v-if="canLogin" class="hidden md:flex items-center gap-3" aria-label="Navigasi Desktop">
                <Link
                    v-if="$page.props.auth?.user"
                    :href="route('dashboard')"
                    class="wh-btn-primary"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Buka Dashboard
                </Link>

                <template v-else>
                    <Link :href="route('login')" class="wh-nav-link">
                        Masuk Petugas
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="wh-btn-primary"
                    >
                        Daftar Akun
                    </Link>
                </template>
            </nav>
        </div>

        <!-- MOBILE FLOATING BOTTOM ACTION BAR (Light Glass) -->
        <nav
            v-if="canLogin"
            class="md:hidden fixed bottom-3 inset-x-4 z-50 bg-white/85 border border-white rounded-2xl backdrop-blur-xl p-2.5 flex items-center gap-2.5 shadow-xl shadow-sky-900/10"
            role="navigation"
            aria-label="Navigasi Aksi Mobile"
        >
            <Link
                v-if="$page.props.auth?.user"
                :href="route('dashboard')"
                class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-md active:scale-98 transition-transform"
            >
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Buka Dashboard
            </Link>

            <template v-else>
                <Link
                    :href="route('login')"
                    class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm shadow-md active:scale-98 transition-transform"
                >
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk Petugas
                </Link>

                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-white/80 backdrop-blur-xl border border-sky-200 text-slate-900 font-semibold text-sm active:scale-98 transition-transform"
                >
                    Daftar Akun
                </Link>
            </template>
        </nav>
    </header>
</template>

<style scoped>
.wh-header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: rgba(255, 255, 255, 0.72);
    border-bottom: 1px solid rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(18px);
    box-shadow: 0 4px 20px -4px rgba(14, 116, 144, 0.08);
    transition: background-color 0.2s ease;
}

.wh-header-inner {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 1.5rem;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
}

.wh-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    color: #0f172a;
}

.wh-brand-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(14, 165, 233, 0.12);
    border: 1px solid rgba(136, 192, 208, 0.25);
}

.wh-brand-name {
    font-size: 1.25rem;
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.1;
    color: #0f172a;
}

.wh-brand-sub {
    font-size: 0.68rem;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-weight: 700;
    color: #475569;
    letter-spacing: 0.08em;
}

.wh-nav-link {
    padding: 0.55rem 1.1rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #334155;
    text-decoration: none;
    transition: color 0.15s ease, background-color 0.15s ease;
    min-height: 44px;
    display: inline-flex;
    align-items: center;
}

.wh-nav-link:hover {
    color: #0284c7;
    background: rgba(224, 242, 254, 0.85);
}

.wh-nav-link:focus-visible {
    outline: 2px solid #88C0D0;
    outline-offset: 2px;
}

.wh-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.55rem 1.25rem;
    background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
    color: #ffffff;
    font-size: 0.9rem;
    font-weight: 700;
    border-radius: 8px;
    text-decoration: none;
    transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    min-height: 44px;
}

.wh-btn-primary:hover {
    background: linear-gradient(135deg, #0284c7 0%, #1d4ed8 100%);
    box-shadow: 0 4px 16px rgba(94, 129, 172, 0.3);
    transform: translateY(-1px);
}

.wh-btn-primary:focus-visible {
    outline: 2px solid #88C0D0;
    outline-offset: 2px;
}
</style>