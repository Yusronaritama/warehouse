<script setup>
defineProps({
    itemsCount: { type: Number, required: true },
    totalUnits: { type: Number, required: true },
    readyItems: { type: Number, required: true },
    lowStockCount: { type: Number, required: true },
    occupancyPercent: { type: Number, default: 0 },
    emptyRacksCount: { type: Number, default: 0 },
});
</script>

<template>
    <div class="mb-6 space-y-3">
        <!-- 1. Header Ringkas Satu Baris (Nordic Dim) -->
        <div class="flex items-center justify-between text-xs px-0.5">
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="font-semibold uppercase tracking-wider text-slate-700 text-[11px] sm:text-xs">
                    Metrik & Indikator Kinerja Gudang
                </span>
                <span class="hidden sm:inline-block text-[#4C566A]">&bull;</span>
                <span class="hidden sm:inline text-slate-500 text-xs">Live Telemetri Aset</span>
            </div>
            <div class="flex items-center gap-2 text-slate-500 text-[11px] font-mono">
                <span class="text-sky-600 font-medium">MySQL WMS</span>
                <span class="text-[#4C566A]">&bull;</span>
                <span class="text-emerald-600 font-medium">Online</span>
            </div>
        </div>

        <!-- 2. 4 Kartu KPI: grid-cols-2 gap-3 di Mobile, lg:grid-cols-4 gap-4 di Desktop (Nordic Dim Surface: bg-white/70 backdrop-blur-xl border-white/80) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4">
            <!-- Metric 1: Total SKU -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl p-3.5 lg:p-4 shadow-xs relative overflow-hidden group hover:border-sky-400/60 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total SKU</span>
                    <span class="p-1 sm:p-1.5 rounded-lg bg-sky-500/15 text-sky-600 border border-sky-400/60">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="text-2xl lg:text-3xl font-bold font-mono tracking-tight text-slate-900">{{ itemsCount }}</span>
                    <span class="text-[10px] sm:text-xs text-slate-500">SKU</span>
                </div>
                <div class="mt-1.5 text-[10px] sm:text-xs text-slate-500 truncate">
                    Total unit: <span class="text-slate-700 font-mono font-semibold">{{ totalUnits }}</span>
                </div>
            </div>

            <!-- Metric 2: Ready / Operasional (Soft Aurora Aman: #A3BE8C) -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl p-3.5 lg:p-4 shadow-xs relative overflow-hidden group hover:border-emerald-400/50 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Siap Pakai</span>
                    <span class="p-1 sm:p-1.5 rounded-lg bg-emerald-500/15 text-emerald-600 border border-emerald-400/50">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="text-2xl lg:text-3xl font-bold font-mono tracking-tight text-emerald-600">{{ readyItems }}</span>
                    <span class="text-[10px] sm:text-xs text-slate-500">SKU</span>
                </div>
                <div class="mt-1.5 text-[10px] sm:text-xs text-slate-500 truncate">
                    Kelayakan: <span class="text-emerald-600 font-mono font-semibold">{{ itemsCount ? Math.round((readyItems / itemsCount) * 100) : 0 }}%</span>
                </div>
            </div>

            <!-- Metric 3: Low Stock Warning (Soft Aurora Menipis/Kritis: #EBCB8B / #BF616A) -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl p-3.5 lg:p-4 shadow-xs relative overflow-hidden group hover:border-amber-400/60 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Stok Menipis</span>
                    <span
                        class="p-1 sm:p-1.5 rounded-lg border transition-colors"
                        :class="lowStockCount > 0 ? 'bg-amber-400/15 text-amber-700 border-amber-400/60' : 'bg-sky-50/90 text-slate-500 border-white/80'"
                    >
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2 flex items-baseline gap-1.5">
                    <span
                        class="text-2xl lg:text-3xl font-bold font-mono tracking-tight"
                        :class="lowStockCount > 0 ? 'text-amber-700' : 'text-slate-900'"
                    >
                        {{ lowStockCount }}
                    </span>
                    <span class="text-[10px] sm:text-xs text-slate-500">kritis</span>
                </div>
                <div
                    class="mt-1.5 text-[10px] sm:text-xs font-medium truncate"
                    :class="lowStockCount > 0 ? 'text-amber-700' : 'text-slate-500'"
                >
                    {{ lowStockCount > 0 ? 'Perlu Restock' : 'Semua stok aman' }}
                </div>
            </div>

            <!-- Metric 4: Actual Rack Occupancy -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl p-3.5 lg:p-4 shadow-xs relative overflow-hidden group hover:border-[#81A1C1]/50 transition-all flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Okupansi Rak</span>
                    <span class="p-1 sm:p-1.5 rounded-lg bg-[#81A1C1]/15 text-blue-600 border border-[#81A1C1]/30">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-2 flex items-baseline gap-1.5">
                    <span class="text-2xl lg:text-3xl font-bold font-mono tracking-tight text-slate-900">{{ occupancyPercent }}%</span>
                    <span class="text-[10px] sm:text-xs text-slate-500">terisi</span>
                </div>
                <div class="mt-1.5 text-[10px] sm:text-xs text-slate-500 truncate font-mono">
                    {{ emptyRacksCount }} slot rak kosong
                </div>
            </div>
        </div>
    </div>
</template>
