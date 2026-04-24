@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        @if(auth()->user()->role == 'admin')
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ \App\Models\Transaksi::count() }}</h3>
                        <p>Total Semua Transaksi</p>
                    </div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ \App\Models\Transaksi::where('status', 'proses')->count() }}</h3>
                        <p>Transaksi Proses</p>
                    </div>
                    <div class="icon"><i class="fas fa-spinner"></i></div>
                </div>
            </div>
        @else
            <div class="col-lg-6 col-12">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ \App\Models\Transaksi::where('nama_customer', auth()->user()->name)->count() }}</h3>
                        <p>Total Pesanan Saya</p>
                    </div>
                    <div class="icon"><i class="fas fa-shopping-basket"></i></div>
                </div>
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card-header border-transparent">
            <h3 class="card-title">Informasi Pengguna</h3>
        </div>
        <div class="card-body">
            <h5>Selamat Datang, <strong>{{ auth()->user()->name }}</strong>!</h5>
            <p>Anda login sebagai: <span class="badge badge-primary">{{ strtoupper(auth()->user()->role) }}</span></p>
            <hr>
            @if(auth()->user()->role == 'customer')
                <p>Ingin mencuci? <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-success">Buat Pesanan Baru Sekarang</a></p>
            @else
                <p>Gunakan menu di samping untuk mengelola transaksi masuk atau mencetak laporan.</p>
            @endif
        </div>
        <div class="card-footer">
            <small class="text-muted">Login terakhir: {{ date('d M Y H:i') }}</small>
        </div>
    </div>
</div>
@endsection