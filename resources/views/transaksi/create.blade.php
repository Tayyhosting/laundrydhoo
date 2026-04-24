@extends('adminlte::page')

@section('title', 'Input Transaksi')

@section('content')
<div class="container-fluid pt-3">
    <div class="row">
        <div class="col-md-8 mx-auto"> <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Input Transaksi</h3>
                </div>
                
                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nama_customer">Nama Pelanggan</label>
                            <input type="text" name="nama_customer" id="nama_customer" class="form-control" 
                                value="{{ auth()->user()->role == 'customer' ? auth()->user()->name : '' }}" 
                                {{ auth()->user()->role == 'customer' ? 'readonly' : 'required' }}>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nomor_customer">Nomor Telepon</label>
                                    <input type="text" name="nomor_customer" id="nomor_customer" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="layanan">Layanan Cucian</label>
                                    <input type="text" name="layanan_cucian" id="layanan" class="form-control" placeholder="Contoh: Cuci Kering" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat_customer">Alamat</label>
                            <textarea name="alamat_customer" id="alamat_customer" class="form-control" rows="2" required></textarea>
                        </div>

                        <hr> <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="harga_satuan">Harga Satuan (Rp)</label>
                                    <input type="number" id="harga_satuan" class="form-control" placeholder="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="berat">Berat (Kg)</label>
                                    <input type="number" step="0.1" id="berat" name="berat" class="form-control" placeholder="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total">Total Harga</label>
                                    <input type="number" id="total" name="harga" class="form-control" readonly style="background-color: #eee;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    $(document).ready(function() {
        // Logika hitung otomatis tetap dipertahankan
        $('#harga_satuan, #berat').on('input', function() {
            let h = parseFloat($('#harga_satuan').val()) || 0;
            let b = parseFloat($('#berat').val()) || 0;
            $('#total').val(Math.round(h * b));
        });
    });
</script>
@endsection