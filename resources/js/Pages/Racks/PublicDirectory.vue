<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import WarehouseBackground from '@/Components/Warehouse/WarehouseBackground.vue';
import WarehouseHeaderBar from '@/Components/Warehouse/WarehouseHeaderBar.vue';
import LiveCameraScanner from '@/Components/Warehouse/LiveCameraScanner.vue';

const props = defineProps({
    racks: {
        type: Array,
        default: () => [],
    },
    highlightedRackCode: {
        type: String,
        default: null,
    },
    scannedQuery: {
        type: String,
        default: null,
    },
    canLogin: {
        type: Boolean,
        default: true,
    },
    canRegister: {
        type: Boolean,
        default: true,
    },
});

const page = usePage();

const searchQuery = ref('');
const selectedZone = ref('ALL');
const onlyShowHighlighted = ref(Boolean(props.highlightedRackCode));
const quickScanInput = ref('');
const isCameraScannerOpen = ref(false);
const showAuthRequiredModal = ref(false);
const pendingEditRackCode = ref(null);

const availableZones = computed(() => {
    const zones = new Set();
    props.racks.forEach((r) => {
        if (r.zone) zones.add(r.zone);
    });
    return ['ALL', ...Array.from(zones).sort()];
});

const filteredRacks = computed(() => {
    return props.racks.filter((rack) => {
        if (onlyShowHighlighted.value && props.highlightedRackCode) {
            if (rack.code.toUpperCase() !== props.highlightedRackCode.toUpperCase()) {
                return false;
            }
        }

        if (selectedZone.value !== 'ALL' && rack.zone !== selectedZone.value) {
            return false;
        }

        if (searchQuery.value.trim()) {
            const q = searchQuery.value.trim().toLowerCase();
            const matchRack =
                rack.code.toLowerCase().includes(q) ||
                rack.label.toLowerCase().includes(q) ||
                rack.zone.toLowerCase().includes(q) ||
                (rack.barcode_code && rack.barcode_code.toLowerCase().includes(q));

            const matchItem = (rack.items || []).some(
                (item) =>
                    item.name.toLowerCase().includes(q) ||
                    item.code.toLowerCase().includes(q) ||
                    (item.category && item.category.toLowerCase().includes(q))
            );

            return matchRack || matchItem;
        }

        return true;
    });
});

const totalItemsAcrossRacks = computed(() => {
    return props.racks.reduce((acc, r) => acc + (r.itemCount || 0), 0);
});

function handleQuickScanSubmit() {
    const code = quickScanInput.value.trim();
    if (!code) return;
    router.visit(route('public.racks', code));
}

function handleEditRackClick(rackCode) {
    if (page.props.auth?.user) {
        router.visit(route('racks.show', rackCode));
    } else {
        pendingEditRackCode.value = rackCode;
        showAuthRequiredModal.value = true;
    }
}
</script>

<template>
    <Head title="Direktori Lokasi Rak & Isi Gudang - WAREFIVE" />

    <div class="relative min-h-screen flex flex-col text-slate-800 selection:bg-sky-500 selection:text-white overflow-x-hidden">
        <!-- Light Glassmorphism Blue-Yellow Gradient Background -->
        <WarehouseBackground />

        <!-- Top Navbar -->
        <WarehouseHeaderBar :can-login="canLogin" :can-register="canRegister" />

        <!-- Main Content -->
        <main class="relative z-10 flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-28 sm:pb-12 space-y-6">
            <!-- Header Card -->
            <div class="bg-white/75 backdrop-blur-xl border border-white/85 rounded-2xl p-6 shadow-lg shadow-sky-900/5">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-300/60 text-xs font-semibold text-sky-700 mb-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>DIREKTORI LOKASI RAK &amp; ISI GUDANG (LIVE)</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Keseluruhan Lokasi Rak &amp; Inventaris
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1">
                            Menampilkan <strong class="text-slate-900">{{ racks.length }}</strong> unit rak dan <strong class="text-slate-900">{{ totalItemsAcrossRacks }}</strong> jenis barang terdaftar. Mode lihat terbuka untuk umum; untuk mengedit data silakan login/daftar.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <Link
                            href="/"
                            class="px-4 py-2.5 rounded-xl bg-white/80 hover:bg-white border border-sky-200 text-xs font-semibold text-slate-700 hover:text-slate-900 transition-colors"
                        >
                            &larr; Beranda
                        </Link>
                        <button
                            type="button"
                            @click="isCameraScannerOpen = true"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold shadow-md shadow-sky-500/20 active:scale-95 transition-all"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Scan QR / Barcode Lagi
                        </button>
                    </div>
                </div>

                <!-- Scanned Result Banner -->
                <div
                    v-if="scannedQuery"
                    class="mt-5 p-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                    :class="highlightedRackCode ? 'bg-emerald-500/10 border border-emerald-400/50 text-emerald-900' : 'bg-amber-400/15 border border-amber-400/60 text-amber-900'"
                >
                    <div class="flex items-center gap-2.5 text-xs sm:text-sm font-medium">
                        <span
                            class="px-2 py-0.5 rounded font-mono text-xs font-bold"
                            :class="highlightedRackCode ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white'"
                        >
                            {{ highlightedRackCode ? 'TERDETEKSI' : 'TIDAK DITEMUKAN' }}
                        </span>
                        <span v-if="highlightedRackCode">
                            Menampilkan hasil scan untuk kode <strong class="font-mono">{{ scannedQuery }}</strong> &rarr; Rak <strong>{{ highlightedRackCode }}</strong>.
                        </span>
                        <span v-else>
                            Kode <strong class="font-mono">{{ scannedQuery }}</strong> tidak cocok dengan rak mana pun. Menampilkan semua rak gudang.
                        </span>
                    </div>

                    <button
                        v-if="highlightedRackCode && onlyShowHighlighted"
                        type="button"
                        @click="onlyShowHighlighted = false"
                        class="px-3.5 py-1.5 rounded-lg bg-white/90 hover:bg-white border border-emerald-300 text-xs font-bold text-emerald-800 shadow-xs shrink-0"
                    >
                        Tampilkan Semua Rak ({{ racks.length }})
                    </button>
                </div>

                <!-- Search, Zone Filter, & Quick Code Jump -->
                <div class="mt-5 pt-5 border-t border-sky-200/70 grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-5 relative">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari nama barang, SKU, kode rak, atau zona..."
                            class="w-full bg-white/85 border border-sky-200 rounded-xl pl-9 pr-3.5 py-2.5 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-sky-500"
                        />
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    <div class="md:col-span-3">
                        <select
                            v-model="selectedZone"
                            class="w-full bg-white/85 border border-sky-200 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-900 focus:outline-none focus:border-sky-500"
                        >
                            <option v-for="z in availableZones" :key="z" :value="z">
                                {{ z === 'ALL' ? 'Semua Zona Gudang' : z }}
                            </option>
                        </select>
                    </div>

                    <form @submit.prevent="handleQuickScanSubmit" class="md:col-span-4 flex gap-2">
                        <input
                            v-model="quickScanInput"
                            type="text"
                            placeholder="Scan / ketik kode rak (cth: A-01)"
                            class="flex-1 bg-white/85 border border-sky-200 rounded-xl px-3 py-2.5 text-xs sm:text-sm font-mono text-slate-900 placeholder-slate-400 focus:outline-none focus:border-sky-500"
                        />
                        <button
                            type="submit"
                            class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold shadow-xs shrink-0 transition-colors"
                        >
                            Cek Rak
                        </button>
                    </form>
                </div>
            </div>

            <!-- Racks & Items Grid -->
            <div v-if="filteredRacks.length === 0" class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-2xl p-12 text-center shadow-sm">
                <p class="text-sm font-semibold text-slate-700">Tidak ada rak atau barang yang sesuai dengan pencarian Anda.</p>
                <button
                    type="button"
                    @click="searchQuery = ''; selectedZone = 'ALL'; onlyShowHighlighted = false"
                    class="mt-3 px-4 py-2 rounded-xl bg-sky-500/15 text-sky-700 text-xs font-bold hover:bg-sky-500/25"
                >
                    Reset Filter
                </button>
            </div>

            <div v-else class="space-y-6">
                <div
                    v-for="rack in filteredRacks"
                    :key="rack.id"
                    class="bg-white/75 backdrop-blur-xl border rounded-2xl p-5 sm:p-6 shadow-lg shadow-sky-900/5 transition-all"
                    :class="highlightedRackCode && rack.code.toUpperCase() === highlightedRackCode.toUpperCase() ? 'border-sky-500 ring-2 ring-sky-400/40' : 'border-white/85'"
                >
                    <!-- Rack Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-sky-200/70">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-gradient-to-r from-sky-500 to-blue-600 text-white font-mono text-xs font-extrabold shadow-xs">
                                    {{ rack.code }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-amber-400/20 border border-amber-400/50 text-amber-800 text-xs font-semibold">
                                    {{ rack.zone }}
                                </span>
                                <span v-if="rack.barcode_code" class="px-2.5 py-1 rounded-lg bg-white/90 border border-sky-200 text-slate-600 font-mono text-[11px]">
                                    {{ rack.barcode_type === 'QR_CODE' ? 'QR' : 'BC' }}: {{ rack.barcode_code }}
                                </span>
                            </div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900 pt-1">
                                {{ rack.label }}
                            </h2>
                            <p class="text-xs text-slate-500">
                                Tipe: {{ rack.type }} &bull; {{ rack.itemCount }} jenis barang &bull; Total {{ rack.totalStock }} unit
                            </p>
                        </div>

                        <div class="flex flex-col sm:items-end gap-2.5">
                            <!-- Capacity Bar -->
                            <div class="flex items-center gap-2.5 w-full sm:w-48">
                                <div class="flex-1 h-2 bg-sky-100 rounded-full overflow-hidden border border-sky-200/80">
                                    <div
                                        class="h-full rounded-full transition-all"
                                        :class="rack.capacityPercent >= 80 ? 'bg-rose-500' : (rack.capacityPercent > 0 ? 'bg-gradient-to-r from-sky-500 to-amber-400' : 'bg-slate-300')"
                                        :style="{ width: `${rack.capacityPercent}%` }"
                                    ></div>
                                </div>
                                <span class="text-xs font-mono font-bold text-slate-700 w-10 text-right">{{ rack.capacityPercent }}%</span>
                            </div>

                            <!-- Edit Action Button (Auth Protected) -->
                            <button
                                type="button"
                                @click="handleEditRackClick(rack.code)"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all active:scale-95"
                                :class="$page.props.auth?.user
                                    ? 'bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white shadow-xs'
                                    : 'bg-white/90 hover:bg-amber-50 border border-amber-300 text-amber-800 shadow-xs'"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path v-if="$page.props.auth?.user" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                {{ $page.props.auth?.user ? 'Edit & Kelola Rak Ini' : 'Login untuk Edit Rak' }}
                            </button>
                        </div>
                    </div>

                    <!-- Items List Inside This Rack -->
                    <div v-if="rack.items.length === 0" class="py-6 text-center text-xs text-slate-500">
                        Belum ada barang yang tersimpan di rak <strong>{{ rack.code }}</strong>.
                    </div>

                    <div v-else class="mt-4">
                        <!-- Mobile Card View (Tanpa Scroll Samping) -->
                        <div class="md:hidden space-y-2.5">
                            <div
                                v-for="item in rack.items"
                                :key="'m-' + item.id"
                                class="p-3.5 rounded-xl bg-white/80 border border-sky-200/80 shadow-xs space-y-2"
                            >
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-slate-900 leading-snug">{{ item.name }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <span class="px-1.5 py-0.5 rounded bg-sky-500/10 border border-sky-300/60 font-mono text-[11px] font-bold text-sky-700">
                                                {{ item.code }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded bg-white border border-sky-200 text-[11px] text-slate-700">
                                                {{ item.category }}
                                            </span>
                                        </div>
                                    </div>

                                    <span
                                        class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border"
                                        :class="item.status === 'Ready' ? 'bg-emerald-500/15 text-emerald-700 border-emerald-400/50' : 'bg-amber-400/20 text-amber-800 border-amber-400/60'"
                                    >
                                        {{ item.status }}
                                    </span>
                                </div>

                                <div class="pt-2 border-t border-sky-100 flex items-center justify-between gap-2 text-xs">
                                    <div class="min-w-0">
                                        <div class="font-mono text-[11px] text-slate-600 truncate">{{ item.location }}</div>
                                        <div class="text-[11px] text-slate-500">Kondisi: {{ item.condition }}</div>
                                    </div>
                                    <div class="shrink-0 text-right font-mono">
                                        <span class="text-base font-extrabold" :class="item.stock <= item.min_stock ? 'text-rose-600' : 'text-slate-900'">
                                            {{ item.stock }}
                                        </span>
                                        <span class="text-[11px] text-slate-500 ml-1">{{ item.unit }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Desktop Table View -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-sky-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        <th class="py-2.5 pr-4">Kode SKU</th>
                                        <th class="py-2.5 px-4">Nama Barang</th>
                                        <th class="py-2.5 px-4">Kategori</th>
                                        <th class="py-2.5 px-4">Lokasi Detail</th>
                                        <th class="py-2.5 px-4 text-right">Stok</th>
                                        <th class="py-2.5 pl-4 text-right">Status &amp; Kondisi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-sky-100 text-xs sm:text-sm">
                                    <tr v-for="item in rack.items" :key="item.id" class="hover:bg-sky-50/70 transition-colors">
                                        <td class="py-3 pr-4 font-mono font-bold text-sky-700 whitespace-nowrap">{{ item.code }}</td>
                                        <td class="py-3 px-4 font-semibold text-slate-900">{{ item.name }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 rounded-md bg-white border border-sky-200 text-xs text-slate-700">
                                                {{ item.category }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 font-mono text-xs text-slate-600">{{ item.location }}</td>
                                        <td class="py-3 px-4 text-right font-mono font-bold whitespace-nowrap" :class="item.stock <= item.min_stock ? 'text-rose-600' : 'text-slate-900'">
                                            {{ item.stock }} <span class="text-xs font-normal text-slate-500">{{ item.unit }}</span>
                                        </td>
                                        <td class="py-3 pl-4 text-right whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border"
                                                :class="item.status === 'Ready' ? 'bg-emerald-500/15 text-emerald-700 border-emerald-400/50' : 'bg-amber-400/20 text-amber-800 border-amber-400/60'"
                                            >
                                                {{ item.status }} &bull; {{ item.condition }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer (Hols x WAREFIVE & Creactivities) -->
        <footer class="relative z-10 border-t border-white/80 py-6 bg-white/70 backdrop-blur-xl text-center text-xs text-slate-600 mb-16 md:mb-0">
            <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div>
                    &copy; {{ new Date().getFullYear() }} <strong class="text-slate-900">Hols</strong> &times; <strong class="text-sky-700">WAREFIVE</strong>. All rights reserved.
                </div>
                <div>
                    Made by <span class="text-slate-900 font-semibold">Creactivities</span> &bull; Fasilitas WH-KRWNG Barat
                </div>
            </div>
        </footer>

        <!-- Live Camera Scanner Modal (Public Mode -> redirects to /gudang-rak/{code}) -->
        <LiveCameraScanner
            v-model="isCameraScannerOpen"
            :public-redirect="true"
        />

        <!-- Auth Required Modal when Guest clicks Edit -->
        <div
            v-if="showAuthRequiredModal"
            class="fixed inset-0 z-[80] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs"
            @click.self="showAuthRequiredModal = false"
        >
            <div class="bg-white/95 backdrop-blur-xl border border-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4 text-center">
                <div class="mx-auto w-12 h-12 rounded-2xl bg-amber-400/20 border border-amber-400/50 flex items-center justify-center text-amber-700">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-900">Login Diperlukan untuk Mengedit</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Anda saat ini berada di mode lihat publik (<em>Read-Only</em>). Untuk mengedit isi atau memindahkan barang di Rak <strong class="font-mono text-sky-700">{{ pendingEditRackCode }}</strong>, silakan masuk atau daftar akun terlebih dahulu.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
                    <Link
                        v-if="canLogin"
                        :href="route('login')"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-sm font-bold shadow-md text-center"
                    >
                        Masuk (Login)
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-900 text-sm font-bold text-center"
                    >
                        Daftar Akun Baru
                    </Link>
                </div>

                <button
                    type="button"
                    @click="showAuthRequiredModal = false"
                    class="text-xs text-slate-500 hover:text-slate-800 underline"
                >
                    Lanjutkan Melihat Saja
                </button>
            </div>
        </div>
    </div>
</template>
