<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const isGuest = computed(() => Boolean(page.props.auth?.isGuest));

const props = defineProps({
    items: { type: Array, required: true },
    categories: { type: Array, required: true },
    rackLocations: { type: Array, default: () => [] },
});

const emit = defineEmits([
    'stockIn',
    'stockOut',
    'updateLocation',
    'scanRack',
    'editItem',
    'deleteItem',
    'openCreateDrawer',
]);

// Filter & Quick Tab States
const quickTab = ref('all'); // 'all' | 'critical' | 'recent'
const searchQuery = ref('');
const selectedCategory = ref('All');
const selectedRack = ref('All');

// Inline editing location state
const editingItemId = ref(null);
const editLocationText = ref('');
const isCustomLocation = ref(false);

// Generate rack options strictly from DB racks (1 option per rack in DB)
const dbRackOptions = computed(() => {
    const options = new Set();

    // 1. Dari props.rackLocations (data rak asli dari tabel rack_locations di DB)
    if (Array.isArray(props.rackLocations)) {
        props.rackLocations.forEach((r) => {
            if (r && r.code) {
                const rawZone = (r.zone || '').trim();
                const zone = rawZone
                    ? (rawZone.toLowerCase().startsWith('zone') ? rawZone : `Zone ${rawZone}`)
                    : `Zone ${r.code.charAt(0)}`;
                options.add(`${zone} (${r.code})`);
            }
        });
    }

    // 2. Pastikan nilai lokasi item yang sedang diedit tetap tampil sebagai opsi aktif
    if (editLocationText.value && editLocationText.value.trim()) {
        options.add(editLocationText.value.trim());
    }

    return Array.from(options).sort();
});

function startEditLocation(item) {
    editingItemId.value = item.id;
    editLocationText.value = item.location;
    // Default mode: pilih dari opsi rak yang ada di DB
    isCustomLocation.value = false;
}

function saveLocation(item) {
    if (editLocationText.value.trim() && editLocationText.value.trim() !== item.location) {
        emit('updateLocation', { item, newLocation: editLocationText.value.trim() });
    }
    editingItemId.value = null;
    isCustomLocation.value = false;
}

function cancelEditLocation() {
    editingItemId.value = null;
    isCustomLocation.value = false;
}

// Extract available rack codes from items & props
const availableRacks = computed(() => {
    const list = new Set();
    if (props.rackLocations && props.rackLocations.length > 0) {
        props.rackLocations.forEach(r => list.add(r.code));
    }
    props.items.forEach(item => {
        if (item.location) {
            const match = item.location.match(/\(([A-Z0-9-]+)\)/);
            if (match && match[1]) list.add(match[1]);
        }
    });
    return Array.from(list);
});

// Filtered and sorted items
const filteredItems = computed(() => {
    let result = [...props.items];

    // Quick Tab filter
    if (quickTab.value === 'critical') {
        result = result.filter(item => item.stock <= item.minStock || item.status === 'Low Stock');
    } else if (quickTab.value === 'recent') {
        result.sort((a, b) => b.id - a.id);
    }

    // Search query filter
    if (searchQuery.value.trim()) {
        const query = searchQuery.value.toLowerCase().trim();
        result = result.filter(item =>
            item.name.toLowerCase().includes(query) ||
            item.code.toLowerCase().includes(query) ||
            item.location.toLowerCase().includes(query) ||
            (item.category && item.category.toLowerCase().includes(query))
        );
    }

    // Category filter
    if (selectedCategory.value !== 'All') {
        result = result.filter(item => item.category === selectedCategory.value);
    }

    // Rack filter
    if (selectedRack.value !== 'All') {
        result = result.filter(item => item.location.includes(selectedRack.value));
    }

    return result;
});
</script>

<template>
    <div id="inventory-table" class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl overflow-hidden shadow-xs mb-6">
        <!-- 1. Action Toolbar: 1 Baris Menempel di Atas Tabel (Nordic Dim Surface: bg-white/70 backdrop-blur-xl) -->
        <div class="p-3.5 lg:p-4 border-b border-white/80 bg-white/70 backdrop-blur-xl flex flex-col gap-3">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <!-- Sisi Kiri: Tab Cepat, Search Input, & Filter Dropdowns -->
                <div class="flex flex-wrap items-center gap-2.5 flex-1">
                    <!-- Tab Cepat ('Semua', 'Stok Kritis', 'Terbaru') -->
                    <div class="inline-flex p-1 rounded-lg bg-white/80 border border-white/80 shrink-0">
                        <button
                            type="button"
                            @click="quickTab = 'all'"
                            class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all"
                            :class="quickTab === 'all' ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-xs font-bold' : 'text-slate-500 hover:text-slate-900'"
                        >
                            Semua
                        </button>
                        <button
                            type="button"
                            @click="quickTab = 'critical'"
                            class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all flex items-center gap-1.5"
                            :class="quickTab === 'critical' ? 'bg-rose-500/20 text-rose-600 border border-rose-400/50 shadow-xs font-bold' : 'text-slate-500 hover:text-rose-600'"
                        >
                            <span>Stok Kritis</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        </button>
                        <button
                            type="button"
                            @click="quickTab = 'recent'"
                            class="px-3 py-1.5 rounded-md text-xs font-semibold transition-all"
                            :class="quickTab === 'recent' ? 'bg-sky-50/90 text-slate-900 border border-white/80 shadow-xs font-bold' : 'text-slate-500 hover:text-slate-900'"
                        >
                            Terbaru
                        </button>
                    </div>

                    <!-- Input Search (bg-white/80 border-white/80 text-slate-900 placeholder-slate-400) -->
                    <div class="relative flex-1 min-w-[180px] max-w-sm">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari SKU, Nama, atau Rak..."
                            class="w-full bg-white/80 border border-white/80 rounded-lg pl-8 pr-3 py-1.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-sky-400/60 focus:ring-1 focus:ring-sky-400 transition-colors"
                        />
                        <svg class="w-3.5 h-3.5 text-slate-500 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <button
                            v-if="searchQuery"
                            @click="searchQuery = ''"
                            class="absolute right-2 top-2 text-slate-500 hover:text-slate-900"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Filter Kategori & Rak -->
                    <div class="flex items-center gap-2">
                        <select
                            v-model="selectedCategory"
                            class="bg-white/80 border border-white/80 rounded-lg py-1.5 px-2.5 text-xs text-slate-900 focus:border-sky-400/60 focus:ring-0"
                        >
                            <option value="All">Semua Kategori</option>
                            <option v-for="cat in categories.filter(c => c !== 'All')" :key="cat" :value="cat">{{ cat }}</option>
                        </select>

                        <select
                            v-if="availableRacks.length > 0"
                            v-model="selectedRack"
                            class="bg-white/80 border border-white/80 rounded-lg py-1.5 px-2.5 text-xs text-slate-900 font-mono focus:border-sky-400/60 focus:ring-0"
                        >
                            <option value="All">Semua Rak</option>
                            <option v-for="rack in availableRacks" :key="rack" :value="rack">Rak {{ rack }}</option>
                        </select>
                    </div>
                </div>

                <!-- Sisi Kanan: Tombol Solid + Tambah Barang & Tombol Sekunder Scan Rak -->
                <div class="flex items-center gap-2 shrink-0 self-end lg:self-center">
                    <!-- Tombol Sekunder: Scan Rak (bg-sky-50/90 hover:bg-sky-100 text-slate-900 border border-white/80) -->
                    <button
                        type="button"
                        @click="emit('scanRack', '')"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-50/90 hover:bg-sky-100 text-slate-900 border border-white/80 text-xs font-semibold transition-all active:scale-95 shadow-xs"
                        title="Buka Pemindai Barcode Rak"
                    >
                        <svg class="w-4 h-4 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        <span>Scan Rak</span>
                    </button>

                    <!-- Tombol CTA Utama: + Tambah Barang -->
                    <button
                        v-if="!isGuest"
                        type="button"
                        @click="emit('openCreateDrawer')"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-bold shadow-xs active:scale-95 transition-all"
                        title="Buka Slide-Over Tambah Barang"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        <span>+ Tambah Barang</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. Mode Desktop (hidden md:block): Tabel Ringkas Maksimal 5 Kolom -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700">
                <!-- Header Tabel: bg-sky-50/90 text-slate-700 border-b border-white/80 -->
                <thead class="bg-sky-50/90 text-[11px] uppercase font-semibold text-slate-700 border-b border-white/80 tracking-wider">
                    <tr>
                        <!-- Kolom 1: Nama + SKU font-mono di 1 sel -->
                        <th class="px-4 py-3">Nama Barang & SKU</th>
                        <!-- Kolom 2: Kategori & Kondisi -->
                        <th class="px-4 py-3">Kategori</th>
                        <!-- Kolom 3: Lokasi Rak + Kapasitas di 1 sel -->
                        <th class="px-4 py-3">Lokasi Rak & Kapasitas</th>
                        <!-- Kolom 4: Jumlah Stok dengan Quick Stepper (-) dan (+) -->
                        <th class="px-4 py-3 text-center">Stok Fisik</th>
                        <!-- Kolom 5: Aksi 1-Klik Langsung (Relokasi, Edit, Hapus) -->
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <!-- Efek Hover Baris Tabel: hover:bg-sky-50/90 -->
                <tbody class="divide-y divide-[#4C566A]/40">
                    <tr
                        v-for="item in filteredItems"
                        :key="item.id"
                        class="hover:bg-sky-50/90 transition-colors group"
                    >
                        <!-- Kolom 1: Nama Barang + SKU font-mono + Soft Aurora Badge Status di 1 sel -->
                        <td class="px-4 py-3.5">
                            <div>
                                <div class="font-medium text-slate-900 group-hover:text-sky-700 transition-colors">
                                    {{ item.name }}
                                </div>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="font-mono text-xs font-semibold text-slate-700 bg-white/80 px-1.5 py-0.5 rounded border border-white/80">
                                        {{ item.code }}
                                    </span>
                                    <!-- Badge Status Soft Aurora -->
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium border"
                                        :class="{
                                            'bg-emerald-500/15 text-emerald-600 border-emerald-400/50': item.status === 'Ready',
                                            'bg-amber-400/15 text-amber-700 border-amber-400/60': item.status === 'Low Stock',
                                            'bg-rose-500/15 text-rose-600 border-rose-400/50': item.status === 'In Maintenance',
                                        }"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full" :class="{
                                            'bg-emerald-500': item.status === 'Ready',
                                            'bg-amber-400': item.status === 'Low Stock',
                                            'bg-rose-500': item.status === 'In Maintenance',
                                        }"></span>
                                        {{ item.status }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- Kolom 2: Kategori & Kondisi -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="inline-block text-xs text-slate-700 bg-white/80 px-2.5 py-1 rounded-md border border-white/80">
                                {{ item.category }}
                            </span>
                            <div class="text-[11px] text-slate-500 mt-1">
                                Kondisi: <span class="text-slate-900 font-medium">{{ item.condition }}</span>
                            </div>
                        </td>

                        <!-- Kolom 3: Lokasi Rak + Kapasitas di 1 sel -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <!-- View Mode -->
                            <div v-if="editingItemId !== item.id" class="flex flex-col gap-1 items-start">
                                <button
                                    type="button"
                                    @click="emit('scanRack', item.location)"
                                    title="Klik untuk membuka mutasi rak ini"
                                    class="inline-flex items-center gap-1.5 font-mono text-xs text-slate-900 bg-white/80 hover:bg-sky-50/90 hover:text-sky-700 hover:border-sky-400/60 px-2.5 py-1 rounded-md border border-white/80 transition-all"
                                >
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                    <span>{{ item.location }}</span>
                                    <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01" />
                                    </svg>
                                </button>
                                <div class="text-[10px] text-slate-500 flex items-center gap-1 pl-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Slot Rak Tersedia</span>
                                </div>
                            </div>

                            <!-- Inline Edit Mode -->
                            <div v-else class="flex flex-col gap-1.5 min-w-[210px]">
                                <div class="flex items-center gap-1">
                                    <!-- Option Box (Select Rak dari DB) -->
                                    <select
                                        v-if="!isCustomLocation"
                                        v-model="editLocationText"
                                        class="bg-white/80 border border-sky-400/60 rounded px-2 py-1 text-xs text-slate-900 font-mono flex-1 focus:outline-none focus:ring-1 focus:ring-sky-400"
                                    >
                                        <option value="" disabled>-- Pilih Rak DB --</option>
                                        <option v-for="opt in dbRackOptions" :key="opt" :value="opt">
                                            {{ opt }}
                                        </option>
                                    </select>

                                    <!-- Input Box (Ketik Manual / Rename) -->
                                    <input
                                        v-else
                                        v-model="editLocationText"
                                        type="text"
                                        class="bg-white/80 border border-sky-400/60 rounded px-2 py-1 text-xs text-slate-900 font-mono flex-1 focus:outline-none focus:ring-1 focus:ring-sky-400"
                                        @keyup.enter="saveLocation(item)"
                                        @keyup.esc="cancelEditLocation"
                                        placeholder="cth: Zone A (A-01) Rak 1"
                                        autofocus
                                    />

                                    <!-- Toggle Button -->
                                    <button
                                        type="button"
                                        @click="isCustomLocation = !isCustomLocation"
                                        class="p-1 rounded bg-white/70 backdrop-blur-xl border border-white/80 text-sky-600 hover:bg-sky-50/90 text-[10px] font-mono"
                                        :title="isCustomLocation ? 'Pilih Rak dari DB' : 'Ketik Manual / Rename'"
                                    >
                                        {{ isCustomLocation ? 'DB' : '✏️' }}
                                    </button>

                                    <!-- Simpan -->
                                    <button
                                        @click="saveLocation(item)"
                                        class="p-1 rounded bg-gradient-to-r from-sky-500 to-blue-600 text-white hover:bg-blue-600"
                                        title="Simpan Lokasi"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>

                                    <!-- Batal -->
                                    <button
                                        @click="cancelEditLocation"
                                        class="p-1 rounded bg-sky-50/90 text-slate-500 hover:text-slate-900"
                                        title="Batal"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="flex items-center justify-between text-[10px] text-slate-500">
                                    <span>{{ isCustomLocation ? 'Mode: Rename Manual' : 'Mode: Opsi Rak DB' }}</span>
                                    <button
                                        type="button"
                                        @click="isCustomLocation = !isCustomLocation"
                                        class="text-sky-600 hover:underline"
                                    >
                                        {{ isCustomLocation ? 'Pilih opsi DB' : '+ Ketik Manual' }}
                                    </button>
                                </div>
                            </div>
                        </td>

                        <!-- Kolom 4: Jumlah Stok dengan Quick Stepper (-) dan (+) -->
                        <td class="px-4 py-3.5 whitespace-nowrap text-center">
                            <div class="inline-flex items-center gap-1.5 bg-white/80 border border-white/80 rounded-lg p-1">
                                <!-- Ghost minus button -->
                                <button
                                    v-if="!isGuest"
                                    type="button"
                                    @click="emit('stockOut', item)"
                                    class="w-6 h-6 rounded flex items-center justify-center text-slate-500 hover:bg-sky-50/90 hover:text-slate-900 active:scale-95 transition-all text-xs font-bold"
                                    title="Stok Keluar (Outbound)"
                                >
                                    -
                                </button>

                                <!-- Angka Stok Font-Mono -->
                                <span
                                    class="font-mono font-bold text-sm min-w-[36px] text-center px-1.5"
                                    :class="item.stock <= item.minStock ? 'text-rose-600' : 'text-slate-900'"
                                >
                                    {{ item.stock }}
                                </span>

                                <!-- Ghost plus button -->
                                <button
                                    v-if="!isGuest"
                                    type="button"
                                    @click="emit('stockIn', item)"
                                    class="w-6 h-6 rounded flex items-center justify-center text-slate-500 hover:bg-sky-50/90 hover:text-slate-900 active:scale-95 transition-all text-xs font-bold"
                                    title="Stok Masuk (Inbound)"
                                >
                                    +
                                </button>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-1 font-mono">
                                {{ item.base_unit || item.unit }} (Min: {{ item.minStock }})
                            </div>
                        </td>

                        <!-- Kolom 5: Aksi 1-Klik Langsung (Atau Badge View-Only untuk Guest) -->
                        <td class="px-4 py-3.5 whitespace-nowrap text-right">
                            <div v-if="!isGuest" class="flex items-center justify-end gap-1">
                                <!-- Tombol Relokasi (hover:bg-sky-500/15 hover:text-sky-700) -->
                                <button
                                    type="button"
                                    @click="startEditLocation(item)"
                                    class="p-1.5 rounded-lg text-slate-500 hover:bg-sky-500/15 hover:text-sky-700 transition-colors"
                                    title="Relokasi Rak"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                </button>

                                <!-- Tombol Edit (hover:bg-amber-400/15 hover:text-amber-700) -->
                                <button
                                    type="button"
                                    @click="emit('editItem', item)"
                                    class="p-1.5 rounded-lg text-slate-500 hover:bg-amber-400/15 hover:text-amber-700 transition-colors"
                                    title="Edit Barang"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </button>

                                <!-- Tombol Hapus (hover:bg-rose-500/15 hover:text-rose-600) -->
                                <button
                                    type="button"
                                    @click="emit('deleteItem', item)"
                                    class="p-1.5 rounded-lg text-slate-500 hover:bg-rose-500/15 hover:text-rose-600 transition-colors"
                                    title="Hapus Barang"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                            <span v-else class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-400/15 border border-amber-400/50 text-[10px] font-mono font-semibold text-amber-800">
                                View-Only
                            </span>
                        </td>
                    </tr>

                    <tr v-if="filteredItems.length === 0">
                        <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                            <p class="text-sm font-medium">Tidak ada barang yang cocok dengan filter pencarian.</p>
                            <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau reset filter.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- 3. Mode Mobile (md:hidden): Card List Vertikal Tanpa Horizontal Scroll (Nordic Dim: bg-white/70 backdrop-blur-xl border-white/80) -->
        <div class="block md:hidden p-3 space-y-3">
            <div
                v-for="item in filteredItems"
                :key="item.id"
                class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl p-3.5 space-y-3 shadow-xs"
            >
                <!-- Card Header: Nama & Status Badge Soft Aurora -->
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h4 class="text-sm font-semibold text-slate-900 leading-tight">{{ item.name }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="font-mono text-xs font-bold text-slate-700 bg-white/80 px-1.5 py-0.5 rounded border border-white/80">
                                {{ item.code }}
                            </span>
                            <span class="text-[11px] text-slate-500 bg-white/80 px-2 py-0.5 rounded border border-white/80">
                                {{ item.category }}
                            </span>
                        </div>
                    </div>

                    <!-- Badge Status Soft Aurora -->
                    <span
                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium border shrink-0"
                        :class="{
                            'bg-emerald-500/15 text-emerald-600 border-emerald-400/50': item.status === 'Ready',
                            'bg-amber-400/15 text-amber-700 border-amber-400/60': item.status === 'Low Stock',
                            'bg-rose-500/15 text-rose-600 border-rose-400/50': item.status === 'In Maintenance',
                        }"
                    >
                        <span class="w-1.5 h-1.5 rounded-full" :class="{
                            'bg-emerald-500': item.status === 'Ready',
                            'bg-amber-400': item.status === 'Low Stock',
                            'bg-rose-500': item.status === 'In Maintenance',
                        }"></span>
                        {{ item.status }}
                    </span>
                </div>

                <!-- Card Meta: Lokasi Rak & Kondisi -->
                <div class="flex items-center justify-between text-xs text-slate-500 pt-2 border-t border-white/80">
                    <button
                        type="button"
                        @click="emit('scanRack', item.location)"
                        class="inline-flex items-center gap-1.5 font-mono text-xs text-slate-900 bg-white/80 px-2 py-1 rounded border border-white/80"
                    >
                        <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        <span>{{ item.location }}</span>
                    </button>
                    <span class="text-[11px] text-slate-500">Kondisi: <span class="text-slate-900 font-medium">{{ item.condition }}</span></span>
                </div>

                <!-- Card Footer Action Bar: Stepper (-) (+), Relokasi, Edit, Hapus -->
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-white/80">
                    <!-- Stock Stepper Cepat -->
                    <div class="inline-flex items-center gap-1.5 bg-white/80 border border-white/80 rounded-lg p-1">
                        <button
                            v-if="!isGuest"
                            type="button"
                            @click="emit('stockOut', item)"
                            class="w-7 h-7 rounded flex items-center justify-center text-slate-500 hover:bg-sky-50/90 hover:text-slate-900 border border-white/80 text-xs font-bold active:scale-95 transition-all"
                            title="Keluar"
                        >
                            -
                        </button>
                        <div class="px-2 text-center">
                            <span class="font-mono font-bold text-xs" :class="item.stock <= item.minStock ? 'text-rose-600' : 'text-slate-900'">
                                {{ item.stock }}
                            </span>
                            <span class="text-[9px] text-slate-500 block font-mono">{{ item.base_unit || item.unit }}</span>
                        </div>
                        <button
                            v-if="!isGuest"
                            type="button"
                            @click="emit('stockIn', item)"
                            class="w-7 h-7 rounded flex items-center justify-center text-slate-500 hover:bg-sky-50/90 hover:text-slate-900 border border-white/80 text-xs font-bold active:scale-95 transition-all"
                            title="Masuk"
                        >
                            +
                        </button>
                    </div>

                    <!-- Direct Action Buttons (Relokasi, Edit, Hapus) -->
                    <div v-if="!isGuest" class="flex items-center gap-1">
                        <!-- Relokasi (Soft Aurora Frost) -->
                        <button
                            type="button"
                            @click="startEditLocation(item)"
                            class="p-2 rounded-lg bg-sky-500/15 text-sky-600 border border-sky-400/60 hover:bg-sky-500/25 transition-colors"
                            title="Relokasi Rak"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </button>

                        <!-- Edit (Soft Aurora Yellow) -->
                        <button
                            type="button"
                            @click="emit('editItem', item)"
                            class="p-2 rounded-lg bg-amber-400/15 text-amber-700 border border-amber-400/60 hover:bg-amber-400/25 transition-colors"
                            title="Edit Barang"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </button>

                        <!-- Hapus (Soft Aurora Red) -->
                        <button
                            type="button"
                            @click="emit('deleteItem', item)"
                            class="p-2 rounded-lg bg-rose-500/15 text-rose-600 border border-rose-400/50 hover:bg-rose-500/25 transition-colors"
                            title="Hapus Barang"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                    <span v-else class="inline-flex items-center px-2.5 py-1 rounded-lg bg-amber-400/15 border border-amber-400/50 text-[11px] font-mono font-semibold text-amber-800">
                        View-Only
                    </span>
                </div>

                <!-- Inline Edit Location on Mobile if activated -->
                <div v-if="editingItemId === item.id" class="p-3 bg-white/80 rounded-xl border border-sky-400/60 space-y-2.5 shadow-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-sky-600 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ isCustomLocation ? 'Rename Lokasi Rak' : 'Pilih Rak dari Database' }}
                        </span>
                        <!-- Toggle Mode Button -->
                        <button
                            type="button"
                            @click="isCustomLocation = !isCustomLocation"
                            class="text-[11px] text-blue-600 hover:text-sky-700 underline font-medium"
                        >
                            {{ isCustomLocation ? '📋 Pilih Rak dari DB' : '✏️ Ketik Manual / Rename' }}
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Mode 1: Opsi Box (Select Dropdown dengan Rak dari DB) -->
                        <select
                            v-if="!isCustomLocation"
                            v-model="editLocationText"
                            class="flex-1 bg-white/70 backdrop-blur-xl border border-white/80 rounded-lg px-2.5 py-2 text-xs text-slate-900 font-mono focus:outline-none focus:border-sky-400/60"
                        >
                            <option value="" disabled>-- Pilih Rak dari Database --</option>
                            <option v-for="opt in dbRackOptions" :key="opt" :value="opt">
                                {{ opt }}
                            </option>
                        </select>

                        <!-- Mode 2: Input Box (Ketik Manual / Rename Bebas) -->
                        <input
                            v-else
                            v-model="editLocationText"
                            type="text"
                            class="flex-1 bg-white/70 backdrop-blur-xl border border-white/80 rounded-lg px-2.5 py-2 text-xs text-slate-900 font-mono focus:outline-none focus:border-sky-400/60"
                            placeholder="cth: Zone A (A-01) Rak 1"
                            autofocus
                        />

                        <!-- Tombol Simpan -->
                        <button
                            @click="saveLocation(item)"
                            class="px-3.5 py-2 rounded-lg bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white text-xs font-semibold active:scale-95 transition-all shadow-xs"
                        >
                            Simpan
                        </button>

                        <!-- Tombol Batal -->
                        <button
                            @click="cancelEditLocation"
                            class="px-3 py-2 rounded-lg bg-sky-50/90 hover:bg-sky-100 text-slate-500 hover:text-slate-900 text-xs font-medium transition-colors"
                        >
                            Batal
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State Mobile -->
            <div v-if="filteredItems.length === 0" class="py-8 text-center text-slate-500 text-xs">
                Tidak ada data barang yang sesuai filter.
            </div>
        </div>
    </div>
</template>
