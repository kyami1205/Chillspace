@extends('layouts.app')

@section('content')
<div class="py-12 mt-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-gray-100 dark:border-gray-700">
            
            <div class="p-6 md:p-8">
                <div class="md:flex md:gap-8">
                    {{-- Left Column: Image --}}
                    <div class="md:w-1/3 mb-6 md:mb-0">
                        @php
                            $coverPhoto = $reservasi->properti->fotoPropertis->where('is_cover', true)->first() 
                                          ?? $reservasi->properti->fotoPropertis->first();
                        @endphp
                        
                        <div class="relative rounded-xl overflow-hidden shadow-md aspect-[4/3]">
                            @if($coverPhoto)
                                <img src="{{ asset('storage/' . $coverPhoto->photo_url) }}" class="w-full h-full object-cover" alt="{{ $reservasi->properti->name }}">
                            @else
                                <div class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-400">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                            <div class="absolute top-2 left-2">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm
                                    {{ $reservasi->status == 'confirmed' ? 'bg-green-500 text-white' : 
                                      ($reservasi->status == 'pending' ? 'bg-yellow-400 text-yellow-900' : 
                                      ($reservasi->status == 'completed' ? 'bg-gray-500 text-white' : 'bg-red-500 text-white')) }}">
                                    {{ ucfirst($reservasi->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Details --}}
                    <div class="md:w-2/3">
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-4 mb-6">
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-1">
                                {{ $reservasi->properti->name }}
                            </h2>
                            <p class="text-gray-500 dark:text-gray-400 flex items-center">
                                <svg class="w-4 h-4 mr-1 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $reservasi->properti->location ?? 'Lokasi tidak tersedia' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            @if($reservasi->properti->type === 'event')
                                <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Tanggal & Waktu</span>
                                    <div class="mt-1 text-lg font-bold text-gray-800 dark:text-gray-100">
                                        {{ \Carbon\Carbon::parse($reservasi->start_datetime)->format('d M Y') }}
                                        <span class="block text-sm font-normal text-gray-600 dark:text-gray-400">
                                            {{ \Carbon\Carbon::parse($reservasi->start_datetime)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($reservasi->end_datetime)->format('H:i') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg flex items-center justify-center">
                                    <div class="text-center">
                                       <i class="fas fa-clock text-teal-500 text-3xl mb-1"></i>
                                       <span class="block text-sm font-semibold text-teal-600 dark:text-teal-400">Sewa Per Jam</span>
                                    </div>
                                </div>
                            @else
                                <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Check-In</span>
                                    <div class="mt-1 text-lg font-bold text-gray-800 dark:text-gray-100">
                                        {{ \Carbon\Carbon::parse($reservasi->start_datetime)->format('d M Y') }}
                                    </div>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Check-Out</span>
                                    <div class="mt-1 text-lg font-bold text-gray-800 dark:text-gray-100">
                                        {{ \Carbon\Carbon::parse($reservasi->end_datetime)->format('d M Y') }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-indigo-50 dark:bg-indigo-900/20 p-6 rounded-xl border border-indigo-100 dark:border-indigo-800 mb-6">
                            @if($reservasi->properti->type === 'event')
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-600 dark:text-gray-400">Harga per Jam</span>
                                    <span class="text-gray-900 dark:text-gray-200 font-medium">Rp {{ number_format($reservasi->properti->price_per_hour, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-gray-600 dark:text-gray-400">Durasi</span>
                                    @php
                                        $minutes = \Carbon\Carbon::parse($reservasi->start_datetime)->diffInMinutes($reservasi->end_datetime);
                                        $hours = floor($minutes / 60);
                                        $mins = $minutes % 60;
                                        $durasiStr = $hours > 0 ? $hours . ' Jam' : '';
                                        if ($mins > 0) $durasiStr .= ' ' . $mins . ' Menit';
                                    @endphp
                                    <span class="text-gray-900 dark:text-gray-200 font-medium">{{ $durasiStr }}</span>
                                </div>
                            @else
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-600 dark:text-gray-400">Harga per Malam</span>
                                    <span class="text-gray-900 dark:text-gray-200 font-medium">Rp {{ number_format($reservasi->properti->price_per_night, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-gray-600 dark:text-gray-400">Durasi</span>
                                    <span class="text-gray-900 dark:text-gray-200 font-medium">
                                        {{ \Carbon\Carbon::parse($reservasi->start_datetime)->startOfDay()->diffInDays(\Carbon\Carbon::parse($reservasi->end_datetime)->startOfDay()) }} Malam
                                    </span>
                                </div>
                            @endif
                            
                            <div class="flex justify-between items-center pt-4 border-t border-indigo-200 dark:border-indigo-800">
                                <span class="text-lg font-bold text-gray-800 dark:text-white">Total Tagihan</span>
                                <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($reservasi->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                              @if($reservasi->pembayaran)
                                <a href="{{ route('payment.show', $reservasi->pembayaran->id) }}" class="flex-1 inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    Lihat Pembayaran
                                </a>
                            @endif
                            <a href="{{ route('reservasi.index') }}" class="inline-flex justify-center items-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-base font-medium rounded-lg text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
