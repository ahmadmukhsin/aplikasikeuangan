@extends('layouts.app')
@section('title', 'Pemasukkan')

@section('content')
@include('layouts.sidebar')
<div class="pagetitle mb-3">
    <h1>Data Pemasukkan</h1>
</div>

<div class="container">
    <div class="card">
        <div class="card-body">
            <!-- Tombol untuk membuka modal tambah pemasukan -->
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPemasukan">
                Tambah Pemasukan
            </button>

            <form method="GET" action="{{ route('pemasukkan') }}"
                class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mt-3 mb-3">

                <div class="d-flex align-items-center gap-2 w-100 w-md-auto">
                    <label for="limit" class="form-label m-0">Tampilkan</label>
                    <select name="limit" id="limit" class="form-select" style="width: 80px;" onchange="this.form.submit()">
                        <option value="5" {{ request('limit') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('limit') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('limit') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('limit') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                    <span class="ms-1">data</span>
                </div>

                <div class="input-group w-100 w-md-auto" style="max-width: 250px;">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari deskripsi...">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>



            <!-- Tabel Data Pemasukan -->
            <div class="table-responsive">
                @if(session('success'))
                <div class="alert alert-info alert-dismissible fade show mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <table class="table table-striped mt-3">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $item)
                        <tr>
                            <td>{{ $data->firstItem() + $key }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                                <!-- Modal Edit Pemasukkan -->
                                <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-labelledby="modalEditLabel{{ $item->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('pemasukkan.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalEditLabel{{ $item->id }}">Edit Pemasukkan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="tanggal" class="form-label">Tanggal</label>
                                                        <input type="date" class="form-control" name="tanggal" value="{{ $item->tanggal }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="deskripsi" class="form-label">Deskripsi</label>
                                                        <input type="text" class="form-control" name="deskripsi" value="{{ $item->deskripsi }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="jumlah" class="form-label">Jumlah</label>
                                                        <input type="number" class="form-control" name="jumlah" value="{{ $item->jumlah }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success w-100">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ route('pemasukkan.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

                <div class="d-flex justify-content-center mt-3">
                    {{ $data->links() }}
                </div>

            </div>
        </div>
    </div>


    <!-- <div class="row d-md-block d-xl-none mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body py-3">
                    <h6 class="text-muted mb-3">Shortcut</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ url('/') }}" class="btn btn-dark w-100">
                            <i class="bi bi-house-door-fill me-2"></i> Dashboard
                        </a>
                        <a href="{{ url('transaksi/pemasukkan') }}" class="btn btn-success w-100">
                            <i class="bi bi-plus-circle me-2"></i> Pemasukkan
                        </a>
                        <a href="{{ url('transaksi/pengeluaran') }}" class="btn btn-danger w-100">
                            <i class="bi bi-dash-circle me-2"></i> Pengeluaran
                        </a>
                        <a href="{{ url('laporan') }}" class="btn btn-primary w-100">
                            <i class="bi bi-bar-chart-line me-2"></i> Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->


</div>

<!-- Modal Tambah Pemasukan -->
<div class="modal fade" id="modalTambahPemasukan" tabindex="-1" aria-labelledby="modalTambahPemasukanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahPemasukanLabel">Tambah Pemasukan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('pemasukkan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" id="deskripsi" name="deskripsi" required>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection