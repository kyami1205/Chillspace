<x-filament-panels::page>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column (2/3 width) --}}
        <div class="lg:col-span-2 flex flex-col gap-6">
            {{-- Informasi Umum --}}
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-6">
                <h4 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Informasi Umum</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Nama Properti</label>
                        <div class="mt-1 text-base text-gray-900 dark:text-white">{{ $record->name }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Tipe Properti</label>
                        <div class="mt-1 text-base text-gray-900 dark:text-white">{{ ucfirst($record->type) }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Kapasitas Orang</label>
                        <div class="mt-1 text-base text-gray-900 dark:text-white">{{ $record->capacity }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Deskripsi</label>
                        <div class="mt-1 text-base text-gray-900 dark:text-white whitespace-pre-wrap">{{ $record->description }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Alamat Lengkap</label>
                        <div class="mt-1 text-base text-gray-900 dark:text-white whitespace-pre-wrap">{{ $record->address }}</div>
                    </div>
                </div>
            </div>
            
            {{-- Fasilitas (Moved to Left Column bottom based solely on grid flow if we wanted exact block, but diagram had it full width bottom. 
               However, user asked for View AND Edit to match. Edit has Fasilitas at BOTTOM Full Width.
               So I should put Fasilitas OUTSIDE this grid or spanning full width at bottom if it's a separate row.) 
               
               Wait, diagram shows Fasilitas at the very bottom spanning everything.
               So the outer grid should wrap Top content, and Fasilitas should be below it. --}}
        </div>

        {{-- Right Column (1/3 width) --}}
        <div class="lg:col-span-1 flex flex-col gap-6">
            {{-- Detail Harga --}}
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-6">
                <h4 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Detail Harga</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Harga per Malam</label>
                        <div class="mt-1 text-base font-semibold text-primary-600 dark:text-primary-400">
                            Rp {{ number_format($record->price_per_night ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Harga per Jam</label>
                        <div class="mt-1 text-base font-semibold text-primary-600 dark:text-primary-400">
                            Rp {{ number_format($record->price_per_hour ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Galeri Foto --}}
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-6">
                <h4 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Galeri Foto</h4>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($record->fotoPropertis ?? [] as $foto)
                        @if($foto->photo_url)
                            <div class="aspect-square rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800 border dark:border-gray-700 relative group">
                                <img src="{{ asset('storage/' . ltrim($foto->photo_url, '/')) }}" 
                                     alt="foto" 
                                     class="w-full h-full object-cover" />
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Fasilitas (Full Width at Bottom) --}}
        <div class="lg:col-span-3 bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-6">
             <h4 class="text-lg font-bold mb-4 text-gray-800 dark:text-white">Fasilitas</h4>
             <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                 @foreach($record->fasilitas ?? collect() as $f)
                     <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                         <span class="text-primary-500">•</span>
                         <span>{{ $f->name }}</span>
                     </div>
                 @endforeach
             </div>
        </div>
    </div>
</x-filament-panels::page>
