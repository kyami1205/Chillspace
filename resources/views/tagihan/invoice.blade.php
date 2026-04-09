<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $pembayaran->id }} - ChillSpace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .shadow-lg { box-shadow: none; }
            .border { border: 1px solid #ddd; }
        }
    </style>
</head>
<body class="bg-gray-100 py-10">

    <div class="max-w-3xl mx-auto bg-white p-8 shadow-lg rounded-lg border border-gray-200">
        {{-- Header --}}
        <div class="flex justify-between items-center border-b pb-6 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">INVOICE</h1>
                <p class="text-gray-500">#INV-{{ str_pad($pembayaran->id, 6, '0', STR_PAD_LEFT) }}</p>
                <div class="mt-2 text-sm text-gray-600">
                    <span class="px-2 py-1 rounded text-xs font-semibold uppercase 
                        {{ $pembayaran->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $pembayaran->status == 'paid' ? 'LUNAS' : strtoupper($pembayaran->status) }}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-blue-600 flex items-center justify-end gap-2">
                    <i class="fas fa-map-marked-alt"></i> ChillSpace
                </h2>
                <p class="text-sm text-gray-500">Jl. Jend. Sudirman No. 1, Jakarta</p>
                <p class="text-sm text-gray-500">info@chillspace.test</p>
            </div>
        </div>

        {{-- Bill To & Property --}}
        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="text-gray-600 font-semibold mb-2">Ditagihkan Kepada:</h3>
                <p class="font-bold text-gray-800">{{ $pembayaran->user->name }}</p>
                <p class="text-sm text-gray-600">{{ $pembayaran->user->email }}</p>
                <p class="text-sm text-gray-600">{{ now()->format('d M Y') }}</p>
            </div>
            <div class="text-right">
                <h3 class="text-gray-600 font-semibold mb-2">Untuk Pembayaran:</h3>
                <p class="font-bold text-gray-800">{{ $pembayaran->reservasi->properti->name }}</p>
                <p class="text-sm text-gray-600">{{ $pembayaran->reservasi->properti->address }}</p>
            </div>
        </div>

        {{-- Details Table --}}
        <div class="border rounded-lg overflow-hidden mb-8">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="p-4 text-sm font-semibold text-gray-600">Deskripsi</th>
                        <th class="p-4 text-sm font-semibold text-gray-600 text-right">Detail</th>
                        <th class="p-4 text-sm font-semibold text-gray-600 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="p-4 text-gray-800">
                            <strong>Sewa Properti</strong><br>
                            <span class="text-sm text-gray-500">{{ $pembayaran->reservasi->properti->type == 'event' ? 'Event Space' : 'Penginapan' }}</span>
                        </td>
                        <td class="p-4 text-right text-gray-600 text-sm">
                            @if($pembayaran->reservasi->properti->type == 'event')
                                {{ \Carbon\Carbon::parse($pembayaran->reservasi->start_datetime)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($pembayaran->reservasi->end_datetime)->format('H:i') }} WIB<br>
                                ({{ \Carbon\Carbon::parse($pembayaran->reservasi->start_datetime)->format('d M Y') }})
                            @else
                                {{ \Carbon\Carbon::parse($pembayaran->reservasi->start_datetime)->format('d M Y') }} - 
                                {{ \Carbon\Carbon::parse($pembayaran->reservasi->end_datetime)->format('d M Y') }}
                            @endif
                        </td>
                        <td class="p-4 text-right font-semibold text-gray-800">
                            Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50">
                        <td colspan="2" class="p-4 text-right font-bold text-gray-800">Total Pembayaran</td>
                        <td class="p-4 text-right font-bold text-blue-600 text-lg">
                            Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Footer --}}
        <div class="border-t pt-6 text-center text-sm text-gray-500">
            <p class="mb-2">Terima kasih atas kepercayaan Anda menggunakan ChillSpace.</p>
            <p>Bukti pembayaran ini sah dan diproses otomatis oleh sistem.</p>
        </div>

        {{-- Print Button --}}
        <div class="mt-8 text-center no-print">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-full shadow-md transition transform hover:scale-105">
                <i class="fas fa-print mr-2"></i> Cetak Invoice / Simpan PDF
            </button>
            <a href="{{ route('tagihan.index') }}" class="block mt-4 text-blue-600 hover:underline">Kembali ke Tagihan Saya</a>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</body>
</html>
