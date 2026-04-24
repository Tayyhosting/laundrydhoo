@extends('adminlte::page')

@section('title', 'Edit Transaksi | LaundryDhoo')

@section('content_header')
    <div class="container-fluid">
        <h1>Update Data Transaksi #{{ $transaksi->id }}</h1>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-warning shadow">
                <div class="card-header">
                    <h3 class="card-title">Formulir Perubahan Data</h3>
                </div>
                
                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Customer</label>
                                    <input type="text" class="form-control" value="{{ $transaksi->nama_customer }}" disabled>
                                    <small class="text-muted text-italic">*Nama customer tidak dapat diubah</small>
                                </div>
                                <div class="form-group">
                                    <label>Status Proses Laundry</label>
                                    <select name="status" class="form-control select2">
                                        <option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>PROSES (Sedang Dikerjakan)</option>
                                        <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>SELESAI (Siap Diambil)</option>
                                        <option value="diambil" {{ $transaksi->status == 'diambil' ? 'selected' : '' }}>DIAMBIL (Sudah Diserahkan)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Layanan Laundry</label>
                                    <input type="text" name="layanan_cucian" class="form-control" value="{{ $transaksi->layanan_cucian }}" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Berat (Kg/Unit)</label>
                                            <input type="number" step="0.1" name="berat" class="form-control" value="{{ $transaksi->berat }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Total Biaya (Rp)</label>
                                            <input type="number" name="harga" class="form-control" value="{{ $transaksi->harga }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong>Kontak:</strong> {{ $transaksi->nomor_customer }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Alamat:</strong> {{ $transaksi->alamat_customer }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-right">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning shadow">
                            <i class="fas fa-save"></i> Simpan Perubahan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    // Logika hitung otomatis saat edit
    $(document).ready(function() {
        // Kita asumsikan harga per unit bisa didapat dari Total / Qty awal
        let hargaPerUnit = {{ $transaksi->harga }} / {{ $transaksi->berat }};

        $('#qty').on('input', function() {
            let qty = $(this).val();
            let totalBaru = qty * hargaPerUnit;
            $('#total').val(Math.round(totalBaru));
        });
    });
</script>
@endsection