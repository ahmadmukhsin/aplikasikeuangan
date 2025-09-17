@extends('layouts.app')
@section('title', 'duitbang home')


@section('content')
@include('layouts.sidebar')
<div class="pagetitle mb-3">
    <h1>Dashboard</h1>
</div>

<section class="section dashboard">
    <div class="row">
        <div class="col-6 col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div
                            class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                            <div class="stats-icon purple mb-2">
                                <i class="iconly-boldTicket"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Pemasukan bulan ini</h6>
                            <h6 class="font-extrabold mb-0">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div
                            class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                            <div class="stats-icon blue mb-2">
                                <i class="iconly-boldPaper"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Pengeluaran bulan ini</h6>
                            <h6 class="font-extrabold mb-0">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div
                            class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                            <div class="stats-icon green mb-2">
                                <i class="iconly-boldWallet"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Total Simpanan</h6>
                            <h6 class="font-extrabold mb-0">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</h6>
                        </div>
                    </div>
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
</section>
@endsection