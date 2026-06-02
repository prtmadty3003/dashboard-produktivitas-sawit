<x-filament-widgets::widget>
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h1 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight italic">Dashboard Operasional</h1>
                <p class="text-gray-500 text-sm font-medium">Monitoring produksi pabrik kelapa sawit realtime - PT. PIS</p>
            </div>
            <div class="flex items-center gap-3 bg-white dark:bg-[#0b0e14] px-5 py-2.5 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-xl">
                <div class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500 shadow-[0_0_10px_#22c55e]"></span>
                </div>
                <span class="text-xs font-black text-gray-700 dark:text-gray-200 uppercase tracking-widest">System Status: <span class="text-green-500">Online</span></span>
            </div>
        </div>

        <!-- Stats Grid (3 Columns) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($this->getStats() as $stat)
            {{-- Menggunakan [--c:color] adalah trik Tailwind v4 untuk variabel dinamis tanpa memicu error CSS --}}
            <div class="bg-white dark:bg-[#0b0e14] border border-gray-200 dark:border-gray-800/60 p-6 rounded-4xl shadow-2xl relative overflow-hidden group hover:border-gray-400 dark:hover:border-gray-500 transition-all duration-500 [--c:{{ $stat['color_hex'] }}]">
                
                <!-- Glow Effect on Hover (Opacity dikontrol Tailwind, bukan CSS Hex) -->
                <div class="absolute -right-4 -top-4 w-24 h-24 blur-3xl opacity-10 group-hover:opacity-30 transition-opacity rounded-full bg-(--c)"></div>

                <!-- Top Row: Icon & Trend -->
                <div class="flex justify-between items-start mb-8">
                    <div class="p-4 rounded-2xl bg-gray-100 dark:bg-gray-900/80 border border-gray-200 dark:border-gray-800 shadow-inner group-hover:scale-110 transition-transform text-(--c)">
                        <x-filament::icon
                            icon="{{ $stat['icon'] }}"
                            class="w-8 h-8"
                        />
                    </div>
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gray-100 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800 backdrop-blur-sm">
                        @if($stat['is_up'])
                            <x-filament::icon icon="heroicon-m-arrow-trending-up" class="w-4 h-4 text-(--c)" />
                        @else
                            <x-filament::icon icon="heroicon-m-arrow-trending-down" class="w-4 h-4 text-red-500" />
                        @endif
                        <span class="text-xs font-black tracking-tighter {{ $stat['is_up'] ? 'text-(--c)' : 'text-red-500' }}">
                            {{ $stat['trend'] }}
                        </span>
                    </div>
                </div>

                <!-- Middle Row: Title & Main Value -->
                <div class="mb-6">
                    <p class="text-[10px] text-gray-400 dark:text-gray-500 font-black uppercase tracking-[0.15em] mb-2">{{ $stat['label'] }}</p>
                    <h2 class="text-5xl font-black text-gray-900 dark:text-white tracking-tighter flex items-baseline gap-2">
                        {{ $stat['value'] }}
                        <span class="text-sm text-gray-400 dark:text-gray-600 font-bold uppercase tracking-widest">{{ $stat['unit'] }}</span>
                    </h2>
                </div>

                <!-- Bottom Row: Target & Progress Bar -->
                <div class="space-y-3">
                    <div class="flex justify-between text-[10px] font-black uppercase tracking-widest">
                        <span class="text-gray-400 dark:text-gray-600">Target: <span class="text-gray-600 dark:text-gray-400">{{ $stat['target'] }}</span></span>
                        <span class="text-gray-500 dark:text-gray-300 font-bold">{{ $stat['percentage'] }}%</span>
                    </div>
                    <div class="w-full h-3 bg-gray-200 dark:bg-gray-900 rounded-full overflow-hidden border border-gray-300 dark:border-gray-800 p-0.5 shadow-inner">
                        {{-- Menggunakan @style untuk membungkus width agar VS Code tidak melakukan validasi CSS --}}
                        <div class="h-full rounded-full transition-all duration-1000 ease-in-out group-hover:brightness-125 bg-(--c) shadow-[0_0_15px_var(--c)]" 
                             @style([
                                "width: {$stat['percentage']}%"
                             ])>
                        </div>
                    </div>
                </div>

                <!-- Card Footer (Live Status) -->
                <div class="mt-8 flex justify-between items-center border-t border-gray-100 dark:border-gray-800/50 pt-5">
                    <span class="text-[9px] text-gray-400 dark:text-gray-700 uppercase font-black tracking-[0.3em] italic">Live Update</span>
                    <div class="flex items-center gap-2 bg-green-500/5 px-3 py-1 rounded-full border border-green-500/10 text-green-500">
                        <div class="w-2 h-2 bg-green-500 rounded-full shadow-[0_0_8px_currentColor]"></div>
                        <span class="text-[10px] font-black uppercase tracking-widest">Active</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-filament-widgets::widget>