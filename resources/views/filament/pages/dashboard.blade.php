@php
    $stats = [
        [
            'label' => $totalProperti,
            'description' => 'Total Properti',
            'color' => 'info',
        ],
        [
            'label' => $totalReservasi,
            'description' => 'Total Reservasi',
            'color' => 'success',
        ],
        [
            'label' => 'Rp' . number_format($totalPembayaran, 0, ',', '.'),
            'description' => 'Total Pembayaran',
            'color' => 'warning',
        ],
        [
            'label' => $pembayaranMenunggu,
            'description' => 'Pembayaran Menunggu',
            'color' => 'danger',
        ],
    ];
@endphp

<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="relative overflow-hidden rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800 ring-1 ring-gray-950/5 dark:ring-white/10">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ $stat['description'] }}
                            </p>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                                {{ $stat['label'] }}
                            </p>
                        </div>
                        <div class="rounded-full bg-gray-100 p-3 dark:bg-gray-700">
                            <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m0 0C5.25 4.097 8.944 2.25 12 2.25s6.75 1.847 6.75 4.125" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Coming Soon Section -->
        <div class="rounded-lg bg-white p-8 shadow-sm dark:bg-gray-800 ring-1 ring-gray-950/5 dark:ring-white/10">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                Fitur Segera Hadir
            </h3>
            <p class="mt-4 text-center text-gray-600 dark:text-gray-400">
                Fitur manajemen properti, reservasi, dan pembayaran akan segera tersedia.
            </p>
        </div>
    </div>
</x-filament-panels::page>

