<x-filament-widgets::widget>
    <div class="space-y-6">
        <!-- Header Dashboard ala Figma -->
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white tracking-tight">Daily Production Dashboard</h1>
            <div class="flex items-center gap-2">
                <span class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Filter by Month</span>
                <span class="px-3 py-1 bg-gray-800 border border-gray-700 rounded text-xs font-bold text-pink-500">APRIL - 2026</span>
            </div>
        </div>

        <!-- Row: FFB Processed (Baris Tunggal Lebar) -->
        <div class="bg-[#0f111a] p-6 rounded-xl border border-gray-800 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-pink-500 rounded-full animate-pulse"></div>
                    <span class="text-sm font-bold text-gray-300 uppercase tracking-tighter">FFB Processed</span>
                </div>
                <span class="text-xl font-black text-white">6,994.46 <span class="text-xs text-gray-500 font-normal">MT</span></span>
            </div>
            
            <!-- Perbaikan Baris 22: Menggunakan bg-linear-to-r -->
            <div class="w-full h-6 bg-gray-900 rounded-full p-1 border border-gray-800">
                <div class="h-full bg-linear-to-r from-pink-700 via-pink-500 to-pink-400 rounded-full shadow-[0_0_15px_rgba(233,30,99,0.5)]" 
                     style="width: 85%"></div>
            </div>

            <div class="mt-2 text-[10px] text-gray-500 flex justify-between">
                <span>6,994.46 Processed</span>
                <span class="text-pink-500 font-bold">Shortfall: 200,000</span>
            </div>
        </div>

        <!-- Row: OER & KER Grid (2 Kolom) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- OER Card -->
            <div class="bg-[#0f111a] p-5 rounded-xl border border-gray-800">
                <div class="flex justify-between items-start mb-4">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest italic">OER Progress</span>
                    <span class="text-lg font-black text-yellow-500">19.86%</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-[10px] text-gray-500 leading-tight">Today <br><span class="text-pink-500 font-bold">17.08%</span></div>
                    <div class="flex-1 h-4 bg-gray-900 rounded-full overflow-hidden border border-gray-800">
                        <div class="h-full bg-pink-600 shadow-[0_0_10px_rgba(233,30,99,0.4)]" style="width: 70%"></div>
                    </div>
                    <div class="text-[10px] text-gray-500 leading-tight text-right">Year to Date <br><span class="text-white font-bold">200,000</span></div>
                </div>
            </div>

            <!-- KER Card -->
            <div class="bg-[#0f111a] p-5 rounded-xl border border-gray-800">
                <div class="flex justify-between items-start mb-4">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest italic">KER Progress</span>
                    <span class="text-lg font-black text-yellow-500">19.86%</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-[10px] text-gray-500 leading-tight">Today <br><span class="text-pink-500 font-bold">17.08%</span></div>
                    <div class="flex-1 h-4 bg-gray-900 rounded-full overflow-hidden border border-gray-800">
                        <div class="h-full bg-pink-600 shadow-[0_0_10px_rgba(233,30,99,0.4)]" style="width: 50%"></div>
                    </div>
                    <div class="text-[10px] text-gray-500 leading-tight text-right">Year to Date <br><span class="text-white font-bold">200,000</span></div>
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>