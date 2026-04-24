@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content_header')
    <h1>Detail Transaksi #{{ $transaksi->id }}</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Lengkap</h3>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th>Tgl Transaksi</th>
                            <td>{{ $transaksi->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $transaksi->nama_customer }}</td>
                        </tr>
                        <tr>
                            <th>Nomor HP</th>
                            <td>{{ $transaksi->nomor_customer }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $transaksi->alamat_customer }}</td>
                        </tr>
                        <tr>
                            <th>Layanan</th>
                            <td>{{ $transaksi->layanan_cucian }}</td>
                        </tr>
                        <tr>
                            <th>Total Harga</th>
                            <td><strong>Rp {{ number_format($transaksi->harga, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge badge-info">{{ strtoupper($transaksi->status) }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection