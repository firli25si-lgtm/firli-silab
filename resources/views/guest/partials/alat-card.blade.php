@php
    $imagePaths = $alat->all_image_paths;
    $carouselId = 'guestAlatCarousel-' . ($context ?? 'home') . '-' . $alat->id;
    $kategoriNama = $alat->kategori->nama_kategori ?? 'Umum';
@endphp
<div class="col-lg-4 col-md-6 tool-item kat-{{ $alat->kategori_id }} wow fadeInUp" data-wow-delay="0.1s">
    <div class="lab-card shadow-sm h-100 d-flex flex-column">
        <div class="lab-img-wrapper p-0 overflow-hidden">
            @if(count($imagePaths) > 1)
                <div id="{{ $carouselId }}" class="carousel slide w-100 h-100" data-bs-ride="carousel">
                    <div class="carousel-inner w-100 h-100">
                        @foreach($imagePaths as $idx => $path)
                            <div class="carousel-item h-100 {{ $idx === 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/' . $path) }}" class="w-100 h-100" style="max-height: 200px; object-fit: cover;" alt="{{ $alat->nama_alat }}">
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark bg-opacity-50 rounded-circle p-2" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark bg-opacity-50 rounded-circle p-2" aria-hidden="true"></span>
                    </button>
                </div>
                <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 start-0 m-2" style="z-index: 2;">
                    <i class="fa fa-images me-1"></i>{{ count($imagePaths) }} Foto
                </span>
            @elseif(count($imagePaths) === 1)
                <img src="{{ asset('storage/' . $imagePaths[0]) }}" class="w-100 h-100" style="max-height: 200px; object-fit: cover;" alt="{{ $alat->nama_alat }}">
            @else
                <div class="d-flex flex-column align-items-center justify-content-center text-secondary">
                    <i class="fa fa-tools fa-3x mb-2 opacity-50"></i>
                    <small class="text-muted">Belum ada foto</small>
                </div>
            @endif

            @if($alat->stok_tersedia > 0)
                <span class="badge badge-available position-absolute top-0 end-0 m-2" style="z-index: 2;">
                    <i class="fa fa-check-circle me-1"></i>Tersedia: {{ $alat->stok_tersedia }} Unit
                </span>
            @else
                <span class="badge badge-borrowed position-absolute top-0 end-0 m-2" style="z-index: 2;">
                    <i class="fa fa-clock me-1"></i>Stok Habis
                </span>
            @endif
        </div>

        @if(count($imagePaths) > 1)
            <div class="d-flex gap-1 px-3 pt-2 overflow-auto bg-light border-bottom pb-2">
                @foreach($imagePaths as $idx => $path)
                    <img src="{{ asset('storage/' . $path) }}"
                         alt="Thumb {{ $idx + 1 }}"
                         data-bs-target="#{{ $carouselId }}"
                         data-bs-slide-to="{{ $idx }}"
                         class="rounded border"
                         style="width: 44px; height: 36px; object-fit: cover; cursor: pointer; flex-shrink: 0;">
                @endforeach
            </div>
        @endif

        <div class="p-4 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-light text-primary border">{{ $kategoriNama }}</span>
                <small class="text-muted fw-bold">Kode: {{ $alat->kode_alat }}</small>
            </div>
            <h5 class="fw-bold mb-2">{{ $alat->nama_alat }}</h5>
            <p class="text-muted small mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($alat->deskripsi ?: 'Peralatan laboratorium terkalibrasi dan siap digunakan untuk kegiatan praktikum.', 110) }}</p>

            @if(!empty($showDetailModal))
                <div class="d-flex gap-2 pt-2 border-top">
                    <button class="btn btn-outline-secondary btn-sm rounded-pill flex-fill btn-detail"
                        data-name="{{ $alat->nama_alat }}"
                        data-code="{{ $alat->kode_alat }}"
                        data-cat="{{ $kategoriNama }}"
                        data-stock="{{ $alat->stok_tersedia }} Unit"
                        data-spec="Kode Alat: {{ $alat->kode_alat }} | Kategori: {{ $kategoriNama }} | Kondisi: {{ ucfirst(str_replace('_', ' ', $alat->kondisi)) }} | Lokasi: {{ $alat->lokasi ?? 'Laboratorium Utama' }}"
                        data-sop="{{ $alat->deskripsi ?: 'Gunakan alat sesuai SOP laboratorium dan kembalikan dalam kondisi baik.' }}">
                        <i class="fa fa-info-circle me-1"></i>Detail
                    </button>
                    <button class="btn btn-primary btn-sm rounded-pill flex-fill btn-book" data-tool="{{ $alat->nama_alat }} ({{ $alat->kode_alat }})">
                        <i class="fa fa-hand-holding me-1"></i>Pinjam
                    </button>
                </div>
            @else
                <a href="{{ url('/#form-pinjam') }}" class="btn btn-primary btn-sm rounded-pill w-100 fw-bold mt-auto">
                    <i class="fa fa-clipboard-check me-1"></i>Ajukan Pinjam Alat Ini
                </a>
            @endif
        </div>
    </div>
</div>
