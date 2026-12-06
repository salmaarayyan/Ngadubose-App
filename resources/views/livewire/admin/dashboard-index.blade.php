<div class="space-y-8" wire:poll.10s>
    
    <div class="bg-white border-b border-slate-100 px-8 py-4 flex justify-between items-center shadow-sm rounded-2xl">
        <h2 class="text-base font-bold text-slate-700">{{ config('wbs.admin.dashboard.title') }}</h2>
        <span class="rounded bg-slate-50 px-2 py-1 font-mono text-xs text-slate-400">{{ str_replace(':date', now()->translatedFormat('d M Y'), config('wbs.admin.dashboard.today')) }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">{{ config('wbs.admin.dashboard.total') }}</span>
                <span class="mt-1 block text-3xl font-black text-navy">{{ $totalTickets }}</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue/10 text-xl text-blue shadow-sm">
                <i class="fas fa-folder-open"></i>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">{{ config('wbs.admin.dashboard.processing') }}</span>
                <span class="mt-1 block text-3xl font-black text-blue">{{ $statusDiproses }}</span>
            </div>
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue/10 text-xl text-blue shadow-sm">
                <i class="fas fa-spinner animate-spin"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">{{ config('wbs.admin.dashboard.completed') }}</span>
                <span class="text-3xl font-black text-emerald-600 mt-1 block">{{ $statusSelesai }}</span>
            </div>
            <div class="bg-emerald-50 text-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center text-xl shadow-sm">
                <i class="fas fa-check-double"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm lg:col-span-2 flex flex-col justify-between">
            <div>
                <h3 class="mb-1 text-sm font-black uppercase tracking-wide text-slate-700">{{ config('wbs.admin.dashboard.status_chart') }}</h3>
                <p class="mb-4 text-xs text-slate-400">{{ config('wbs.admin.dashboard.status_description') }}</p>
            </div>
            <div class="w-full max-w-[240px] mx-auto py-2" wire:ignore>
                <canvas id="chartStatus"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm lg:col-span-3 flex flex-col justify-between">
            <div>
                <h3 class="mb-1 text-sm font-black uppercase tracking-wide text-slate-700">{{ config('wbs.admin.dashboard.category_chart') }}</h3>
                <p class="mb-4 text-xs text-slate-400">{{ config('wbs.admin.dashboard.category_description') }}</p>
            </div>
            <div class="w-full h-full min-h-[240px]" wire:ignore>
                <canvas id="chartKategori"></canvas>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stats = [
                {{ $statusDiterima }}, 
                {{ $statusDiverifikasi }}, 
                {{ $statusDiproses }}, 
                {{ $statusSelesai }}
            ];
            
            const kategori = [
                {{ $gratifikasi }}, 
                {{ $benturanKepentingan }}, 
                {{ $korupsi }}, 
                {{ $pelanggaranAturan }}, 
                {{ $lainnya }}
            ];

            if (typeof window.initAdminCharts === 'function') {
                window.initAdminCharts(stats, kategori);
            }
        });
    </script>
    @endpush

</div>