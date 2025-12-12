@extends('customer.template')

@section('content')
    <!-- ====== HEADER PROFIL MITRA ====== -->
    <section class="py-5 pt-10"
        style="background: linear-gradient(90deg, #93aefd, #3b6bf6); color:white; border-radius: 10px">
        <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">

            {{-- FOTO PROFIL --}}
            <div class="flex-shrink-0 text-center text-md-start">
                <img src="{{ $mitraDetail->photos ? asset('storage/' . $mitraDetail->photos) : 'https://cdn-icons-png.flaticon.com/512/848/848043.png' }}"
                    alt="Profil Mitra" class="rounded-circle shadow" style="width:140px; height:140px; object-fit:cover;">
            </div>

            {{-- INFORMASI PROFIL --}}
            <div class="flex-grow-1 text-center text-md-start">
                <h1 class="fw-bold mb-2">{{ $mitraDetail->business_name }}</h1>
                <p class="mb-1 fs-6"><i class="ti ti-map-pin"></i> {{ $mitraDetail->address }}</p>
                <p class="mb-0 fs-6">📞 {{ $mitraDetail->phone ?? 'No phone number' }}</p>
            </div>

            {{-- SLOGAN DI SAMPING --}}
            <div class="text-center text-md-end flex-shrink-0" style="max-width:300px;">
                @if ($mitraDetail->slogan)
                    <p class="fst-italic fw-semibold mb-0" style="font-size:1.1rem; color:#dbeafe;">
                        "{{ $mitraDetail->slogan }}"
                    </p>
                @else
                    <p class="fst-italic fw-semibold mb-0" style="font-size:1.1rem; color:#dbeafe;">
                        "Layanan laundry terbaik untuk Anda"
                    </p>
                @endif
            </div>

        </div>
    </section>



    <!-- ====== DAFTAR LAYANAN ====== -->
    <section class="container my-5">
        <h2 class="text-primary fw-bold mb-4 text-center">Layanan Tersedia</h2>

        <div class="row g-3">
            @foreach ($mitraDetail->services as $service)
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:15px; transition: transform 0.3s;">

                        {{-- GAMBAR LAYANAN --}}
                        @if ($service->image)
                            <img src="{{ asset('uploads/services/' . $service->image) }}" class="card-img-top"
                                style="height:140px; object-fit:cover; border-top-left-radius:15px; border-top-right-radius:15px;">
                        @else
                            <img src="https://via.placeholder.com/400x140?text=No+Image" class="card-img-top"
                                style="height:140px; object-fit:cover; border-top-left-radius:15px; border-top-right-radius:15px;">
                        @endif

                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="fw-semibold mb-1">{{ $service->name }}</h6>
                            <p class="text-muted flex-grow-1 mb-2" style="font-size:0.85rem;">
                                {{ $service->description ?? 'Tidak ada deskripsi' }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary" style="font-size:0.95rem;">Rp
                                    {{ number_format($service->price, 0, ',', '.') }}</span>
                                <form action="{{ route('cart.add', $service->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-primary rounded-pill px-3 py-1">
                                        Tambahkan keranjang
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>



    <section class="container my-5">

        <div class="row g-4">

            <!-- KOLOM ULASAN (KIRI) -->
            <div class="col-lg-7 col-md-7 col-12">

                <!-- CARD ULASAN -->
                <div class="card border-0 shadow-sm p-4 mb-4"
                    style="border-radius:15px; background: linear-gradient(135deg, #d4e0ee, #d4deeb);">

                    <h4 class="fw-bold mb-3 text-primary text-center">Ulasan Pelanggan</h4>

                    @php
                        $topReviews = $mitraDetail->reviews->take(2); // ambil 5 teratas
                        $moreReviews = $mitraDetail->reviews->skip(2); // sisanya
                    @endphp

                    <!-- 5 ULASAN PERTAMA -->
                    @forelse ($topReviews as $review)
                        <div class="border-bottom pb-3 mb-3">
                            <strong style="color:#1e3a8a;">{{ $review->user->name }}</strong>

                            <div class="text-warning" style="font-size:1.1rem;">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span
                                        class="{{ $i <= $review->rating ? 'text-warning' : 'text-secondary' }}">&#9733;</span>
                                @endfor
                            </div>

                            <p class="mb-1">{{ $review->comment }}</p>

                            @if ($review->photo)
                                <img src="{{ asset('storage/' . $review->photo) }}"
                                    style="width:110px; height:110px; object-fit:cover; border-radius:12px;"
                                    class="mt-2 shadow-sm">
                            @endif

                            <small class="text-muted d-block mt-1">
                                {{ $review->created_at->diffForHumans() }}
                            </small>
                        </div>
                    @empty
                        <p class="text-muted text-center">Belum ada ulasan.</p>
                    @endforelse


                    <!-- SISANYA DIMASUKKAN ACCORDION -->
                    @if ($moreReviews->count() > 0)
                        <div class="accordion mt-3" id="moreReviewsAccordion">
                            <div class="accordion-item border-0" style="background: transparent;">

                                <h2 class="accordion-header" id="headingMoreReviews">
                                    <button class="accordion-button collapsed fw-semibold text-primary" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseMoreReviews"
                                        aria-expanded="false" aria-controls="collapseMoreReviews">
                                        Tampilkan {{ $moreReviews->count() }} ulasan lainnya
                                    </button>
                                </h2>

                                <div id="collapseMoreReviews" class="accordion-collapse collapse"
                                    aria-labelledby="headingMoreReviews" data-bs-parent="#moreReviewsAccordion">

                                    <div class="accordion-body">

                                        @foreach ($moreReviews as $review)
                                            <div class="border-bottom pb-3 mb-3">
                                                <strong style="color:#1e3a8a;">{{ $review->user->name }}</strong>

                                                <!-- BINTANG SAMA DENGAN ATAS -->
                                                <div class="text-warning" style="font-size:1.1rem;">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span
                                                            class="{{ $i <= $review->rating ? 'text-warning' : 'text-secondary' }}">
                                                            &#9733;
                                                        </span>
                                                    @endfor
                                                </div>

                                                <p class="mb-1">{{ $review->comment }}</p>

                                                @if ($review->photo)
                                                    <img src="{{ asset('storage/' . $review->photo) }}"
                                                        style="width:110px; height:110px; object-fit:cover; border-radius:12px;"
                                                        class="mt-2 shadow-sm">
                                                @endif

                                                <small class="text-muted d-block mt-1">
                                                    {{ $review->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        @endforeach

                                    </div>

                                </div>

                            </div>
                        </div>
                    @endif


                </div>

            </div>


            <!-- KOLOM FORM ULASAN (KANAN) -->
            <div class="col-lg-5 col-md-5 col-12">

                <div class="card border-0 shadow-sm p-4"
                    style="border-radius:15px; background: linear-gradient(135deg, #f2f7fd, #e7f1ff);">

                    <h4 class="fw-bold mb-3 text-center text-primary">Berikan Ulasan Anda</h4>

                    <form action="{{ route('customer.review.store', $mitraDetail->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3 text-center">
                            <label class="form-label d-block mb-2">Rating</label>
                            <div class="star-rating mb-2 justify-content-center">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="star" data-value="{{ $i }}">&#9733;</span>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Komentar</label>
                            <textarea name="comment" rows="3" class="form-control" placeholder="Tulis ulasan Anda..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto (opsional)</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            Kirim Ulasan
                        </button>
                    </form>
                </div>

            </div>

        </div>


        <!-- TENTANG LAUNDRY (DIPINDAHKAN KE PALING BAWAH FULL WIDTH) -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm p-4" style="border-radius:15px; background: #f1f5f9;">

                    <h4 class="fw-bold mb-3 text-primary">Tentang Laundry</h4>

                    <p>No. 1 Laundry Terlengkap & Terdekat di Indonesia</p>

                    <ul class="list-unstyled mb-3">
                        <li>📍 {{ $mitraDetail->address }}</li>
                        <li>📞 {{ $mitraDetail->phone ?? '-' }}</li>
                        <li>🕘 09:00-20:00 (Weekday) & 09:00-17:00 (Weekend)</li>
                        <li>💌 Kirim E-mail</li>
                    </ul>

                    <h6 class="fw-semibold mb-2">Media Sosial</h6>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="#" class="btn btn-outline-primary btn-sm">Instagram</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">Facebook</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">TikTok</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">YouTube</a>
                        <a href="#" class="btn btn-outline-primary btn-sm">X</a>
                    </div>

                </div>
            </div>
        </div>

    </section>


    <!-- STYLE STAR & CARD -->

    <style>
        .star-rating {
            display: flex;
            cursor: pointer;
            font-size: 1.8rem;
            color: #b8b8b8;
        }

        .star-rating .star:hover,
        .star-rating .star.hover,
        .star-rating .star.selected {
            color: #ffc107;
        }

        .list-group-item {
            border: none;
            padding-left: 0;
            padding-right: 0;
        }

        @media (max-width: 992px) {

            .col-lg-3,
            .col-lg-6 {
                margin-bottom: 20px;
            }
        }
    </style>


    {{-- 
    <!-- STYLE BINTANG -->
    <style>
        .star-rating {
            display: flex;
            /* flex-direction: row-reverse; */
            justify-content: flex-start;
            cursor: pointer;
            font-size: 1.5rem;
            color: #ccc;
        }

        .star-rating .star:hover,
        .star-rating .star.hover,
        .star-rating .star.selected {
            color: #ffc107;
        }
    </style> --}}

    <!-- SCRIPT BINTANG INTERAKTIF -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const stars = document.querySelectorAll('.star-rating .star');
            const ratingInput = document.getElementById('rating');

            stars.forEach(star => {
                star.addEventListener('mouseover', () => {
                    resetStars();
                    star.classList.add('hover');
                    highlightStars(star.dataset.value);
                });

                star.addEventListener('mouseout', () => {
                    resetStars();
                    highlightStars(ratingInput.value);
                });

                star.addEventListener('click', () => {
                    ratingInput.value = star.dataset.value;
                    resetStars();
                    highlightStars(ratingInput.value);
                });
            });

            function resetStars() {
                stars.forEach(s => s.classList.remove('hover', 'selected'));
            }

            function highlightStars(rating) {
                stars.forEach(s => {
                    if (s.dataset.value <= rating) s.classList.add('selected');
                });
            }
        });
    </script>



    <!-- ====== CTA BUTTON FIXED ====== -->
    <div class="fixed-bottom d-flex justify-content-start p-3" style="pointer-events:none;">
        <a href="{{ route('customer.dashboard') }}" class="btn btn-gradient-primary shadow-lg rounded-pill px-5 py-3"
            style="pointer-events:auto; background: linear-gradient(90deg,#1e3a8a,#2563eb); color:white; font-weight:600;">
            Kembali
        </a>
    </div>

    <style>
        .card:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection
