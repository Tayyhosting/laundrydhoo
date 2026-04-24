<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Tampilan Tabel (Disesuaikan dengan Role)
    public function index()
    {
        if (auth()->user()->role == 'admin') {
            $transaksis = Transaksi::latest()->get();
        } else {
            $transaksis = Transaksi::where('nama_customer', auth()->user()->name)
                                    ->latest()->get();
        }
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        return view('transaksi.create');
    }

    // Proses Simpan Data
    public function store(Request $request)
    {
        $request->validate([
            'nomor_customer'  => 'required',
            'alamat_customer' => 'required',
            'layanan_cucian'  => 'required',
            'berat'           => 'required|numeric',
        ]);

        $isCustomer = auth()->user()->role == 'customer';

        // LOGIKA PERHITUNGAN (Agar tidak 0)
        // Jika form mengirimkan input name="harga", kita pakai itu. 
        // Jika tidak, kita hitung manual di sini.
        $totalHarga = $request->harga; 

        if (!$totalHarga || $totalHarga == 0) {
            $layanan = strtolower($request->layanan_cucian);
            $hargaPerKilo = 0;

            if (str_contains($layanan, 'kering')) {
                $hargaPerKilo = 5000;
            } elseif (str_contains($layanan, 'setrika')) {
                $hargaPerKilo = 7000;
            } else {
                $hargaPerKilo = 5000; // Default
            }
            $totalHarga = $request->berat * $hargaPerKilo;
        }

        Transaksi::create([
            'nama_customer'   => $isCustomer ? auth()->user()->name : $request->nama_customer,
            'nomor_customer'  => $request->nomor_customer,
            'alamat_customer' => $request->alamat_customer,
            'layanan_cucian'  => $request->layanan_cucian,
            'berat'           => $request->berat,
            'harga'           => $totalHarga,
            'status'          => 'proses',
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi Berhasil Disimpan!');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:proses,selesai,diambil',
            'berat'  => 'required|numeric',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        // Update harga otomatis saat edit jika berat berubah
        $layanan = strtolower($request->layanan_cucian ?? $transaksi->layanan_cucian);
        $hargaPerKilo = str_contains($layanan, 'setrika') ? 7000 : 5000;
        $totalHarga = $request->berat * $hargaPerKilo;

        $transaksi->update([
            'status'         => $request->status,
            'layanan_cucian' => $request->layanan_cucian ?? $transaksi->layanan_cucian,
            'berat'          => $request->berat,
            'harga'          => $totalHarga,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Data diperbarui!');
    }

    public function show($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        if (auth()->user()->role !== 'admin' && $transaksi->nama_customer !== auth()->user()->name) {
            abort(403);
        }
        return view('transaksi.show', compact('transaksi'));
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();
        return redirect()->route('transaksi.index')->with('success', 'Data dihapus!');
    }

    public function cetakLaporan()
    {
        $transaksis = Transaksi::latest()->get();
        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksis'));
        return $pdf->stream('Laporan-Laundry.pdf');
    }
}