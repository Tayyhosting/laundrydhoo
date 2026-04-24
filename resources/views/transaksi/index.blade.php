@extends('adminlte::page')

@section('title', 'Daftar Transaksi')

@section('content_header')
    <h1>Data Transaksi Laundry</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tabel Transaksi</h3>
            <div class="card-tools">
                {{-- KUNCI 1: Tombol Cetak Laporan hanya untuk Admin --}}
                @if(auth()->user()->role == 'admin')
                    <a href="{{ route('transaksi.laporan') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> Cetak PDF
                    </a>
                @endif
                
                {{-- Tombol Tambah bisa diakses semua (Admin & Customer) --}}
                <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Transaksi
                </a>
            </div>
        </div>
        
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Customer</th>
                        <th>Layanan</th>
                        <th>Berat</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->nama_customer }}</td>
                        <td>{{ $t->layanan_cucian }}</td>
                        <td>{{ $t->berat }}</td>
                        <td>Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $t->status == 'selesai' ? 'badge-success' : 'badge-warning' }}">
                                {{ strtoupper($t->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            {{-- AKSI UMUM: Lihat Detail & Struk --}}
                            <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- KUNCI 2: Edit & Hapus hanya muncul jika User adalah Admin --}}
                            @if(auth()->user()->role == 'admin')
                                <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('css')
    <style>
        .table td, .table th { vertical-align: middle; }
    </style>
@endsection