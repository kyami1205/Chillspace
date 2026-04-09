<x-app-layout>
    <div class="py-12">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Left Column: Property Details (span 2 on md+) -->
                        <div class="md:col-span-2">
                            @if($properti->fotoPropertis->count() > 0)
                                <img src="{{ asset('storage/' . $properti->fotoPropertis->first()->photo_url) }}" alt="{{ $properti->name }}" class="w-full h-64 object-cover rounded-lg mb-4">
                            @else
                                <img src="https://via.placeholder.com/800x600" alt="Placeholder" class="w-full h-64 object-cover rounded-lg mb-4">
                            @endif

                            <h1 class="text-3xl font-bold mb-2">{{ $properti->name }}</h1>
                            <p class="text-gray-600 dark:text-gray-400 mb-4"><i class="fas fa-map-marker-alt"></i> {{ $properti->address }}</p>
                            
                            <div class="prose dark:prose-invert mb-6">
                                {{ $properti->description }}
                            </div>

                            <h3 class="text-xl font-semibold mb-2">Fasilitas</h3>
                            <ul class="grid grid-cols-2 gap-2 mb-6">
                                @foreach($properti->fasilitas as $fasilitas)
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-2"></i> {{ $fasilitas->name }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Right Column: Booking Button + Modal (Alpine) -->
                        <div x-data="{ open: false }" class="md:col-span-1">
                            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md sticky top-24">
                                <h2 class="text-2xl font-bold mb-3">Pesan Sekarang</h2>
                                <p class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                                    @if($properti->type === 'event')
                                        Rp {{ number_format($properti->price_per_hour ?? 0, 0, ',', '.') }} <span class="text-sm text-gray-500 dark:text-gray-400">/ jam</span>
                                    @else
                                        Rp {{ number_format($properti->price_per_night ?? 0, 0, ',', '.') }} <span class="text-sm text-gray-500 dark:text-gray-400">/ malam</span>
                                    @endif
                                </p>

                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Kapasitas: <strong>{{ $properti->capacity }}</strong> orang</p>

                                <button @click="open = true" class="w-full inline-flex items-center justify-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a2 2 0 00-2 2v2H6a2 2 0 00-2 2v6a2 2 0 002 2h8a2 2 0 002-2V8a2 2 0 00-2-2h-2V4a2 2 0 00-2-2z"/></svg>
                                    Ajukan Reservasi
                                </button>
                            </div>

                            <!-- Modal -->
                            <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center px-4">
                                <div class="absolute inset-0 bg-black/50" @click="open = false"></div>

                                <div @keydown.escape.window="open = false" class="relative w-full max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                                    <div class="flex items-center justify-between p-4 border-b dark:border-gray-700">
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Form Reservasi - {{ $properti->name }}</h3>
                                        <button @click="open = false" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                                            <span class="sr-only">Close</span>
                                            ✕
                                        </button>
                                    </div>

                                    <div class="p-6">
                                        <form action="{{ route('reservasi.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="properti_id" value="{{ $properti->id }}">

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                @if($properti->type === 'event')
                                                    {{-- FORM KHUSUS EVENT SPACE (Hourly) --}}
                                                    <div class="md:col-span-2">
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Sewa</label>
                                                        <input type="date" name="tanggal" required min="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 p-2" />
                                                    </div>
                                                    
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jam Mulai</label>
                                                        <input type="time" name="jam_mulai" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 p-2" />
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jam Selesai</label>
                                                        <input type="time" name="jam_selesai" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 p-2" />
                                                    </div>
                                                    
                                                    <div class="md:col-span-2 text-xs text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 p-2 rounded">
                                                        <i class="fas fa-info-circle mr-1"></i> Sewa hanya berlaku untuk 1 hari. Untuk acara multi-hari, silakan hubungi admin.
                                                    </div>
                                                @else
                                                    {{-- FORM KHUSUS PENGINAPAN/STAY (Nightly) --}}
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Check-In</label>
                                                        <input type="date" name="checkin" required min="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 p-2" />
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Check-Out</label>
                                                        <input type="date" name="checkout" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 p-2" />
                                                    </div>
                                                @endif

                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah Tamu</label>
                                                    <input type="number" name="jumlah_tamu" min="1" max="{{ $properti->capacity }}" value="1" class="mt-1 block w-32 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 p-2" required />
                                                    <p class="text-xs text-gray-500 mt-1">Maks. {{ $properti->capacity }} orang</p>
                                                </div>
                                            </div>

                                            <div class="mt-6 flex gap-3 justify-end">
                                                <button type="button" @click="open = false" class="px-4 py-2 rounded-md bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200">Batal</button>
                                                <button type="submit" class="px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Ajukan Reservasi</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
