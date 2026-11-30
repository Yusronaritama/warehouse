<script setup>
defineProps({
    logs: {
        type: Array,
        required: true,
    },
});

function formatDate(isoString) {
    if (!isoString) return '-';
    const date = new Date(isoString);
    return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}
</script>

<template>
    <div class="bg-white/70 backdrop-blur-xl border border-white/80 rounded-xl p-5 shadow-lg">
        <div class="flex items-center justify-between pb-4 border-b border-white/80">
            <div class="flex items-center gap-2.5">
                <span class="p-1.5 bg-sky-50/90 text-sky-600 border border-white/80 rounded-md">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Log Aktivitas & Audit Pemindaian Barcode</h2>
                    <p class="text-xs text-slate-500">Riwayat kronologis pemindaian, registrasi, status toggle, dan pencetakan stiker rak.</p>
                </div>
            </div>
            <span class="text-xs px-2.5 py-1 rounded bg-white/80 border border-white/80 text-slate-700 font-mono">
                {{ logs.length }} Entri Terakhir
            </span>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-sky-50/90 text-slate-700 uppercase text-[10px] tracking-wider border-b border-white/80">
                    <tr>
                        <th class="py-3 px-3">Waktu & Tanggal</th>
                        <th class="py-3 px-3">Aksi</th>
                        <th class="py-3 px-3">Kode Barcode</th>
                        <th class="py-3 px-3">Lokasi Rak</th>
                        <th class="py-3 px-3">Operator</th>
                        <th class="py-3 px-3">Catatan / Detail Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#4C566A]/40">
                    <tr v-for="log in logs" :key="log.id" class="hover:bg-sky-50/90 transition-colors">
                        <!-- Waktu -->
                        <td class="py-2.5 px-3 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                            {{ formatDate(log.created_at) }}
                        </td>

                        <!-- Action Badge -->
                        <td class="py-2.5 px-3">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border font-mono"
                                :class="{
                                    'bg-emerald-500/15 text-emerald-600 border-emerald-400/50': log.action === 'GENERATE',
                                    'bg-sky-500/15 text-sky-600 border-sky-400/60': log.action === 'SCAN',
                                    'bg-amber-400/15 text-amber-700 border-amber-400/60': log.action === 'PRINT',
                                    'bg-[#81A1C1]/15 text-blue-600 border-[#81A1C1]/30': log.action === 'STATUS_CHANGE',
                                    'bg-rose-500/15 text-rose-600 border-rose-400/50': log.action === 'DELETE' || log.action === 'SCAN_FAILED',
                                }"
                            >
                                {{ log.action }}
                            </span>
                        </td>

                        <!-- Barcode -->
                        <td class="py-2.5 px-3 font-mono font-bold text-slate-900 text-xs">
                            {{ log.barcode_code || '-' }}
                        </td>

                        <!-- Rak -->
                        <td class="py-2.5 px-3">
                            <span v-if="log.rack_code" class="font-mono text-sky-600 font-semibold">
                                Rak {{ log.rack_code }}
                            </span>
                            <span v-else class="text-slate-500">-</span>
                        </td>

                        <!-- Operator -->
                        <td class="py-2.5 px-3 text-slate-900">
                            {{ log.operator }}
                        </td>

                        <!-- Notes -->
                        <td class="py-2.5 px-3 text-slate-500 text-[11px]">
                            {{ log.notes || '-' }}
                        </td>
                    </tr>

                    <!-- Empty Log State -->
                    <tr v-if="logs.length === 0">
                        <td colspan="6" class="py-6 text-center text-slate-500 text-xs">
                            Belum ada riwayat aktivitas atau pemindaian barcode yang tercatat.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
