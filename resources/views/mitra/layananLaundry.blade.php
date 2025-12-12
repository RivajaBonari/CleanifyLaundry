@extends('mitra.layout.template')
@section('content')
    <div class="container py-4">

        {{-- =============== CAROUSEL =============== --}}
        <div id="carouselLayanan" class="carousel slide mb-4" data-bs-ride="carousel">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselLayanan" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#carouselLayanan" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselLayanan" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner rounded-4 shadow-sm">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/images/products/s1.jpg') }}" class="d-block w-100"
                        style="height:250px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/products/s11.jpg') }}" class="d-block w-100"
                        style="height:250px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/products/s4.jpg') }}" class="d-block w-100"
                        style="height:250px; object-fit:cover;">
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselLayanan" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselLayanan" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
            </button>

        </div>


        {{-- =============== BUTTON TAMBAH LAYANAN =============== --}}
        <div class="text-center mb-4">
            <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Layanan
            </button>
        </div>



        <div class="row g-4">
            @foreach ($services as $service)
                <div class="col-md-3">
                    <div class="card shadow-sm h-10 d-flex flex-column border border-light-subtle">

                        {{-- GAMBAR --}}
                        <img src="/uploads/services/{{ $service->image }}" class="card-img-top"
                            style="height:160px; object-fit:cover;">

                        <div class="card-body d-flex flex-column">

                            {{-- NAMA --}}
                            <h5 class="card-title">{{ $service->name }}</h5>

                            {{-- HARGA --}}
                            <p class="fw-bold text-primary">Rp {{ number_format($service->price) }}</p>

                            {{-- DESKRIPSI --}}
                            <p class="text-muted"
                                style="
                        min-height: 55px;
                        max-height: 55px;
                        overflow: hidden;
                        text-overflow: ellipsis;">
                                {{ $service->description }}
                            </p>

                            <div class="d-flex justify-content-between">

                                {{-- EDIT --}}
                                <button class="btn btn-sm btn-warning px-3" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $service->id }}">
                                    Edit
                                </button>

                                {{-- HAPUS --}}
                                <form action="{{ route('mitra.service.delete', $service->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger px-3">Hapus</button>
                                </form>

                            </div>


                        </div>
                    </div>
                    {{-- ===== MODAL EDIT (UNIQUE PER SERVICE) ===== --}}
                    <div class="modal fade" id="modalEdit{{ $service->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form class="modal-content" method="POST"
                                action="{{ route('mitra.service.update', $service->id) }}" enctype="multipart/form-data">

                                @csrf
                                @method('PUT')

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Layanan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">

                                    {{-- Name --}}
                                    <div class="mb-3">
                                        <label class="form-label">Nama Layanan</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ $service->name }}" required>
                                    </div>

                                    {{-- Price --}}
                                    <div class="mb-3">
                                        <label class="form-label">Harga</label>
                                        <input type="number" name="price" class="form-control"
                                            value="{{ $service->price }}" required>
                                    </div>

                                    {{-- Description --}}
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="description" class="form-control" rows="3">{{ $service->description }}</textarea>
                                    </div>

                                    {{-- OLD IMAGE --}}
                                    <div class="mb-3">
                                        <label class="form-label d-block">Gambar Saat Ini</label>
                                        <img src="/uploads/services/{{ $service->image }}" class="img-fluid rounded mb-2"
                                            width="150">
                                    </div>

                                    {{-- NEW IMAGE --}}
                                    <div class="mb-3">
                                        <label class="form-label">Ganti Gambar (opsional)</label>
                                        <input type="file" name="image" class="form-control" accept="image/*">
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>


    </div>

    {{-- =============== MODAL TAMBAH LAYANAN =============== --}}
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ route('mitra.service.store') }}"
                enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Layanan</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    {{-- Price --}}
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    {{-- Image --}}
                    <div class="mb-3">
                        <label class="form-label">Gambar Layanan</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>
        </div>
    </div>
@endsection
