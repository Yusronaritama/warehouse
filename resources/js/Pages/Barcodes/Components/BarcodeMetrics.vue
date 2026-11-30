<script setup>
defineProps({
    metrics: {
        type: Object,
        default: () => ({
            totalBarcodes: 0,
            activeCount: 0,
            inactiveCount: 0,
            totalScans: 0,
        }),
    },
    filterStatus: {
        type: String,
        default: 'ALL',
    },
});

const emit = defineEmits(['selectStatus']);
</script>

<template>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Barcodes -->
        <div
            @click="emit('selectStatus', 'ALL')"
            class="cursor-pointer bg-white/70 backdrop-blur-xl border rounded-xl p-4 transition-all"
            :class="filterStatus === 'ALL' ? 'border-sky-400/60 bg-sky-500/10 ring-1 ring-[#88C0D0]/30' : 'border-white/80 hover:border-sky-400/60'"
        >
            <div class="text-xs text-slate-500 font-semibold uppercase">Total Barcode Rak</div>
            <div class="text-2xl font-bold font-mono text-slate-900 mt-1">{{ metrics.totalBarcodes }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Semua entri rak terdaftar</div>
        </div>

        <!-- Card 2: Barcode Aktif -->
        <div
            @click="emit('selectStatus', 'ACTIVE')"
            class="cursor-pointer bg-white/70 backdrop-blur-xl border rounded-xl p-4 transition-all"
            :class="filterStatus === 'ACTIVE' ? 'border-emerald-400/50 bg-emerald-500/10 ring-1 ring-[#A3BE8C]/30' : 'border-white/80 hover:border-emerald-400/50'"
        >
            <div class="text-xs text-slate-500 font-semibold uppercase flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Barcode Aktif
            </div>
            <div class="text-2xl font-bold font-mono text-emerald-600 mt-1">{{ metrics.activeCount }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Siap scan di rak gudang</div>
        </div>

        <!-- Card 3: Barcode Nonaktif -->
        <div
            @click="emit('selectStatus', 'INACTIVE')"
            class="cursor-pointer bg-white/70 backdrop-blur-xl border rounded-xl p-4 transition-all"
            :class="filterStatus === 'INACTIVE' ? 'border-rose-400/50 bg-rose-500/10 ring-1 ring-[#BF616A]/30' : 'border-white/80 hover:border-rose-400/50'"
        >
            <div class="text-xs text-slate-500 font-semibold uppercase flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                Barcode Nonaktif
            </div>
            <div class="text-2xl font-bold font-mono text-rose-600 mt-1">{{ metrics.inactiveCount }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Ditangguhkan / diganti</div>
        </div>

        <!-- Card 4: Total Pemindaian -->
        <div class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl p-4">
            <div class="text-xs text-slate-500 font-semibold uppercase flex items-center gap-1.5">
                <span class="h-2 w-2 rounded-full bg-sky-500"></span>
                Total Pemindaian
            </div>
            <div class="text-2xl font-bold font-mono text-sky-600 mt-1">{{ metrics.totalScans }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">Akumulasi scan fisik</div>
        </div>
    </div>
</template>
