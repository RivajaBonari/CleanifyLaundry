@extends('customer.template')

@section('content')
    <!-- ====== SEARCH & FILTER ====== -->
    <section style="background: linear-gradient(135deg, #bfcffe, #6088fa); padding:30px 20px;">
        <div style="max-width:1100px; margin:auto;">
            <div class="row g-3">
                <!-- SEARCH -->
                <div class="col-md-8">
                    <input type="text" id="searchMitra" class="form-control"
                        placeholder="Cari laundry berdasarkan nama atau alamat..."
                        style="padding:12px; border-radius:12px; border:1px solid #909090; background:#e5e5e5; color:#4b4b4b; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);">
                </div>

                <!-- FILTER LOKASI -->
                <div class="col-md-4">
                    <select id="filterLokasi" class="form-select"
                        style="padding:12px; border-radius:12px; border:1px solid #909090; background:#e5e5e5; color:#4b4b4b; box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);">
                        <option value="">Semua Lokasi</option>
                        <option value="Medan">Medan</option>
                        <option value="Jakarta">Jakarta</option>
                        <option value="Bandung">Bandung</option>
                        <option value="Surabaya">Surabaya</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== DAFTAR MITRA LAUNDRY ====== -->
    <section style="background: linear-gradient(135deg, #d7dde6, #b4c0d0); padding:60px 20px;">
        <div style="max-width:1100px; margin:auto;">

            <h2 style="color:#4e4e4e; font-weight:700; margin-bottom:35px; text-align:center;">
                Mitra Laundry Terdekat
            </h2>

            <div class="row g-4" id="listMitra">

                @foreach ($mitra as $m)
                    <div class="col-md-3 col-sm-6 col-12 mitra-card" data-nama="{{ strtolower($m->business_name) }}"
                        data-alamat="{{ strtolower($m->address) }}" data-lokasi="{{ strtolower($m->address) }}">

                        <div class="card border-0 h-100"
                            style="border-radius:18px; background: rgba(237, 237, 237, 0.9); color:#ffffff; transition: transform 0.3s, box-shadow 0.3s;">

                            <img src="{{ $m->photos ? asset('storage/' . $m->photos) : 'https://cdn-icons-png.flaticon.com/512/848/848043.png' }}"
                                class="card-img-top" style="height:160px; object-fit:cover; border-radius:18px 18px 0 0;">

                            <div class="card-body d-flex flex-column">

                                <h5 class="card-title" style="font-weight:600; color:#333333;">
                                    {{ $m->business_name }}
                                </h5>

                                <p class="text-muted" style="font-size:0.9rem; color:#333333;">
                                    <i class="ti ti-map-pin"></i>
                                    {{ $m->address ?? 'Alamat belum diisi' }}
                                </p>

                                @php
                                    $avg = $m->reviews->avg('rating');
                                    $avgRating = round($avg, 1);

                                    $fullStars = floor($avg);
                                    $halfStar = $avg - $fullStars >= 0.25 && $avg - $fullStars <= 0.75 ? 1 : 0;
                                    $emptyStars = 5 - ($fullStars + $halfStar);
                                @endphp

                                <p style="margin:0; font-size:1.1rem;">
                                    <span class="star-rating">

                                        {{-- Full Stars --}}
                                        @for ($i = 0; $i < $fullStars; $i++)
                                            <span class="star-full">★</span>
                                        @endfor

                                        {{-- Half Star --}}
                                        @if ($halfStar)
                                            <span class="star-half"></span>
                                        @endif

                                        {{-- Empty Stars --}}
                                        @for ($i = 0; $i < $emptyStars; $i++)
                                            <span class="star-empty">☆</span>
                                        @endfor

                                    </span>

                                    @if ($avgRating)
                                        <span style="color:#3b82f6;"> ({{ $avgRating }})</span>
                                    @else
                                        <span class="text-muted">(0)</span>
                                    @endif
                                </p>



                                <a href="{{ route('customer.mitra.detail', $m->id) }}" class="btn w-100 mt-3"
                                    style="border-radius:25px; background: linear-gradient(90deg,#1e40af,#3b82f6); color:white; font-weight:600; transition: all 0.3s;">
                                    Lihat Layanan
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

        <!-- Pesan jika kosong -->
        <p id="noMitraMessage" class="text-center mt-3" style="display:none; font-style:italic; color:#e6d8d8;">
            😔 Mitra laundry tidak ditemukan.
        </p>
    </section>
    <style>
        .star-rating {
            display: inline-flex;
            align-items: center;
            gap: 1px;
        }

        .star {
            font-size: 1.25rem;
            line-height: 1;
            font-weight: 700;
            display: inline-block;
            width: 1.1rem;
            text-align: center;
        }

        .star-full {
            color: #fbbf24;
            /* amber-400 */
        }

        .star-empty {
            color: #d1d5db;
            /* gray-300 */
        }

        .star-half {
            position: relative;
            color: #d1d5db;
        }

        .star-half::before {
            content: "★";
            position: absolute;
            left: 0;
            width: 50%;
            overflow: hidden;
            color: #fbbf24;
        }

        .star-half::after {
            content: "☆";
            color: #d1d5db;
        }
    </style>

    <!-- ====== CTA BUTTON FIXED ====== -->
    <div class="fixed-bottom d-flex justify-content-end p-3" style="pointer-events:none;">
        <a href="#" class="btn btn-gradient-primary shadow-lg rounded-pill d-flex align-items-center gap-2 px-4 py-2"
            style="pointer-events:auto; background: linear-gradient(90deg,#2563eb,#1e3a8a); color:white; font-weight:600;">

            <img src="{{ asset('assets/images/logos/chat.png') }}" alt="bantuan" style="width:22px; height:22px;">

            <span style="font-size:14px;">Bantuan</span>
        </a>
    </div>


    <!-- Hover effect untuk card -->
    <script>
        document.querySelectorAll('.mitra-card .card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
                card.style.boxShadow = '0 10px 25px rgba(59,130,246,0.4)'; // shadow biru
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
            });
        });
    </script>
@endsection
