@extends('layouts.app')

@section('content')
<div class="py-12 mt-10">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-gray-100 dark:border-gray-700">
            
            {{-- Header --}}
            <div class="px-6 py-4 bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Detail Tagihan #{{ $pembayaran->id }}
                </h2>
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase
                    {{ $pembayaran->status == 'paid' ? 'bg-green-100 text-green-800' : 
                      ($pembayaran->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                      ($pembayaran->status == 'failed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                    {{ ucfirst($pembayaran->status) }}
                </span>
            </div>

            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    {{-- Left Column: Payment Info --}}
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">Informasi Pembayaran</h3>
                        
                        <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg mb-6">
                            <div class="mb-3">
                                <span class="text-sm text-gray-500 dark:text-gray-400 block">Total Tagihan</span>
                                <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="text-sm text-gray-500 dark:text-gray-400 block">Metode Pembayaran</span>
                                <span class="font-medium text-gray-800 dark:text-gray-200">Bank Transfer (BCA)</span>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500 dark:text-gray-400 block">Tanggal Pembayaran</span>
                                <span class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ ($pembayaran->status == 'paid' || ($pembayaran->status == 'pending' && $pembayaran->file_bukti)) && $pembayaran->tgl_bayar 
                                        ? \Carbon\Carbon::parse($pembayaran->tgl_bayar)->format('d M Y H:i') 
                                        : '-' }}
                                </span>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex flex-col gap-3">
                            {{-- Tampilkan form jika: Status Unpaid OR Failed OR (Pending tapi belum ada Bukti) --}}
                            @if(in_array($pembayaran->status, ['unpaid', 'failed']) || ($pembayaran->status == 'pending' && !$pembayaran->file_bukti))
                                <form method="POST" action="{{ route('tagihan.upload', $pembayaran->id) }}" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Bukti (JPG/PNG)</label>
                                        <input type="file" name="bukti" class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" required>
                                    </div>
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                        Kirim Bukti Pembayaran
                                    </button>
                                </form>
                            @endif
                            
                            @if($pembayaran->status == 'paid')
                                <a href="{{ route('tagihan.invoice', $pembayaran->id) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Unduh Invoice
                                </a>
                            @endif

                            <a href="{{ route('tagihan.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                Kembali ke Daftar
                            </a>
                        </div>
                    </div>

                    {{-- Right Column: Property & Proof --}}
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">Detail Reservasi</h3>
                        
                        <div class="border rounded-lg overflow-hidden mb-6 dark:border-gray-700">
                            @php
                                $coverPhoto = $pembayaran->reservasi->properti->fotoPropertis->where('is_cover', true)->first() 
                                              ?? $pembayaran->reservasi->properti->fotoPropertis->first();
                            @endphp
                            <div class="h-32 bg-gray-200 w-full relative">
                                @if($coverPhoto)
                                    <img src="{{ asset('storage/' . $coverPhoto->photo_url) }}" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute bottom-0 left-0 bg-black/50 w-full p-2 text-white">
                                    <p class="font-bold truncate">{{ $pembayaran->reservasi->properti->name }}</p>
                                </div>
                            </div>
                            <div class="p-3 bg-white dark:bg-gray-800">
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                    <i class="fas fa-map-marker-alt mr-1"></i> {{ $pembayaran->reservasi->properti->location ?? 'Lokasi' }}
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-calendar mr-1"></i> 
                                    {{ \Carbon\Carbon::parse($pembayaran->reservasi->start_datetime)->format('d M') }} - 
                                    {{ \Carbon\Carbon::parse($pembayaran->reservasi->end_datetime)->format('d M Y') }}
                                </p>

                                @if($pembayaran->reservasi->properti->type === 'event')
                                    @php
                                        $start = \Carbon\Carbon::parse($pembayaran->reservasi->start_datetime);
                                        $end = \Carbon\Carbon::parse($pembayaran->reservasi->end_datetime);
                                        $minutes = $start->diffInMinutes($end);
                                        $hours = floor($minutes / 60);
                                        $mins = $minutes % 60;
                                        $durasiStr = $hours > 0 ? $hours . ' Jam' : '';
                                        if ($mins > 0) $durasiStr .= ' ' . $mins . ' Menit';
                                    @endphp
                                    <p class="text-sm font-semibold text-teal-600 dark:text-teal-400 mt-1">
                                        <i class="fas fa-clock mr-1"></i> Durasi: {{ $durasiStr }} 
                                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">({{ $start->format('H:i') }} - {{ $end->format('H:i') }})</span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if($pembayaran->file_bukti)
                            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-2">Bukti Pembayaran</h3>
                            <div class="border rounded-lg p-2 dark:border-gray-700">
                                <a href="{{ asset('storage/' . $pembayaran->file_bukti) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $pembayaran->file_bukti) }}" class="w-full rounded h-auto object-cover max-h-64" alt="Bukti Transfer">
                                </a>
                                <p class="text-xs text-center text-gray-500 mt-1">Klik gambar untuk memperbesar</p>
                            </div>
                        @else
                            <div class="bg-yellow-50 text-yellow-800 p-4 rounded-lg text-sm">
                                <i class="fas fa-exclamation-circle mr-1"></i> Belum ada bukti pembayaran yang diunggah.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
