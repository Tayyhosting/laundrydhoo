<!DOCTYPE html>
<html>
<head>
    <title>Laporan_Penjualan_ridhoLaundry</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #f2f2f2; padding: 10px; }
        td { padding: 8px; }
        .text-right { text-align: right; }
        .total-row { background-color: #eee; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENJUALAN RIDHOO LAUNDRY</h2>
        <p>Tanggal Cetak: {{ date('d F Y') }} | Oleh: {{ auth()->user()->name }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Customer</th>
                <th>Layanan</th>
                <th>Berat</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($transaksis as $t)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td>{{ $t->created_at->format('d/m/Y') }}</td>
                <td>{{ $t->nama_customer }}</td>
                <td>{{ $t->layanan_cucian }}</td>
                <td align="center">{{ $t->berat }}</td>
                <td align="right">Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                <td align="center">{{ strtoupper($t->status) }}</td>
            </tr>
            @php $grandTotal += $t->harga; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" align="right">TOTAL PENDAPATAN</td>
                <td align="right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px; float: right; width: 200px; text-align: center;">
        <p>Hormat Kami,</p>
        <br><br><br>
        <p><strong>Admin BROO RIDHO</strong></p>
    </div>
</body>
</html>