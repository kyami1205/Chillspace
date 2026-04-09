<div class="card reservation-card mb-3">
    <div class="row g-0">
        <div class="col-md-4">
            @php
                $coverPhoto = $reservasi->properti->fotoPropertis->where('is_cover', true)->first() 
                              ?? $reservasi->properti->fotoPropertis->first();
            @endphp

            @if($coverPhoto)
                <img src="{{ asset('storage/' . $coverPhoto->photo_url) }}" class="img-fluid rounded-start h-100 property-image" alt="{{ $reservasi->properti->name }}" style="object-fit:cover;">
            @else
                <img src="https://placehold.co/600x400?text=No+Image" class="img-fluid rounded-start h-100 property-image" alt="No Image">
            @endif
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <h5 class="card-title mb-1">{{ $reservasi->properti->name }}</h5>
                    <span class="status-badge" data-status="{{ $reservasi->status }}">{{ $reservasi->status }}</span>
                </div>
                <p class="card-text text-muted mb-2"><i class="fas fa-map-marker-alt me-1"></i> {{ $reservasi->properti->location ?? 'Lokasi tidak tersedia' }}</p>
                <div class="d-flex mb-3">
                    <div class="me-4">
                        <small class="text-muted d-block">Check-in</small>
                        <span class="fw-bold">{{ \Carbon\Carbon::parse($reservasi->start_datetime)->format('d M Y') }}</span>
                    </div>
                    <div class="me-4">
                        <small class="text-muted d-block">Check-out</small>
                        <span class="fw-bold">{{ \Carbon\Carbon::parse($reservasi->end_datetime)->format('d M Y') }}</span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Harga</small>
                        <span class="fw-bold text-primary">Rp {{ number_format($reservasi->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
                
                @if($reservasi->status == 'pending')
                    <div class="alert alert-warning py-2 mb-3 d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <small>
                            <strong>Batas Pembayaran:</strong> 
                            {{ \Carbon\Carbon::parse($reservasi->created_at)->addHours(24)->format('d M Y, H:i') }}
                            (24 Jam dari pemesanan)
                        </small>
                    </div>
                @endif
                
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('reservasi.show', $reservasi->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Detail Reservasi</a>
                    @if($reservasi->pembayaran && !($hidePayment ?? false))
                        <a href="{{ route('payment.show', $reservasi->pembayaran->id) }}" class="btn btn-primary btn-sm rounded-pill px-3">Lihat Pembayaran</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
