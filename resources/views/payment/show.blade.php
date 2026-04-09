<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg text-center p-8">
                
                <div class="mb-6 text-green-500">
                    <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

                <h1 class="text-3xl font-bold mb-4 text-gray-900 dark:text-gray-100">Reservasi Berhasil Dibuat!</h1>
                <p class="text-gray-600 dark:text-gray-400 mb-8">
                    Terima kasih telah melakukan reservasi untuk <strong>{{ $pembayaran->reservasi->properti->name }}</strong>.
                    Silakan selesaikan pembayaran Anda untuk mengonfirmasi pesanan.
                </p>

                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg mb-8 max-w-md mx-auto">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Total Pembayaran</p>
                    <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                    
                    <hr class="my-4 border-gray-200 dark:border-gray-600">
                    
                    <p class="text-sm font-semibold mb-2">Transfer ke Rekening BCA:</p>
                    <p class="text-lg font-mono bg-white dark:bg-gray-800 py-2 px-4 rounded border">123-456-7890</p>
                    <p class="text-sm mt-1">a.n. Chillspace Corp</p>
                </div>

                <div class="flex justify-center space-x-4">
                    <a href="{{ route('tagihan.index') }}" class="btn btn-primary bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg">
                        Lihat Tagihan Saya
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
