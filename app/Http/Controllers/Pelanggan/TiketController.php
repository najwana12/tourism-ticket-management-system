<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\ObjekWisata;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentMethod;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TiketController extends Controller
{
    public function index()
    {
        $user = Auth::guard('pelanggan')->user();
        $tikets = $user->tikets()->with('objekWisata')->latest()->get();
        return view('pelanggan.tiket-saya', compact('tikets'));
    }

    public function show($id)
    {
        $tiket = Tiket::with(['pelanggan', 'objekWisata', 'paymentMethod'])->findOrFail($id);
        if ($tiket->id_pelanggan !== Auth::guard('pelanggan')->id()) {
            abort(403);
        }
        return view('pelanggan.detail-tiket', compact('tiket'));
    }

    public function create($id)
    {
        $objekWisata = ObjekWisata::findOrFail($id);
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        return view('pelanggan.pesan-tiket', compact('objekWisata', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_objek_wisata' => 'required|exists:objek_wisatas,id_objek_wisata',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'jumlah_tiket' => 'required|integer|min:1',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $objekWisata = ObjekWisata::findOrFail($request->id_objek_wisata);
        $totalHarga = $objekWisata->harga_tiket * $request->jumlah_tiket;
        
        // <--- AWAL UBAHAN: Generate nomor invoice yang ROBUST --->
        // Hanya cari nomor invoice yang berupa angka untuk menghindari konflik dengan data lama
        $lastInvoice = Tiket::where('invoice_number', 'REGEXP', '^[0-9]+$')
                             ->max('invoice_number');
        
        $invoiceNumber = $lastInvoice ? $lastInvoice + 1 : 100001;
        // <--- AKHIR UBAHAN --->
        
        // Generate kode tiket unik dan lebih acak
        do {
            $ticketCode = 'TKT-' . strtoupper(Str::random(6));
        } while (Tiket::where('ticket_code', $ticketCode)->exists());
        
        $tiket = Tiket::create([
            'invoice_number' => $invoiceNumber,
            'ticket_code' => $ticketCode,
            'id_pelanggan' => Auth::guard('pelanggan')->user()->id_pelanggan,
            'id_objek_wisata' => $request->id_objek_wisata,
            'payment_method_id' => $request->payment_method_id,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'jumlah_tiket' => $request->jumlah_tiket,
            'total_harga' => $totalHarga,
            'status' => 'pending',
        ]);

        // Arahkan langsung ke halaman detail tiket
        return redirect()->route('pelanggan.tiket.show', $tiket->id_tiket)
                    ->with('success', 'Tiket berhasil dipesan! Silakan lakukan pembayaran.');
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $tiket = Tiket::findOrFail($id);
        if ($tiket->id_pelanggan !== Auth::guard('pelanggan')->id()) {
            abort(403);
        }
        
        if ($request->hasFile('bukti_pembayaran')) {
            $image = $request->file('bukti_pembayaran');
            $imageName = time() . '_bukti_' . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/bukti_pembayaran'), $imageName);
            
            $tiket->update(['bukti_pembayaran' => $imageName]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu konfirmasi dari admin.');
    }

    public function cetakPdf($id)
    {
        $tiket = Tiket::with(['pelanggan', 'objekWisata'])->findOrFail($id);

        if ($tiket->id_pelanggan !== Auth::guard('pelanggan')->id()) {
            abort(403);
        }
        if ($tiket->status !== 'dibayar') {
            return redirect()->back()->with('error', 'Tiket hanya bisa dicetak jika sudah dibayar.');
        }
        
        $data = [
            'tiket' => $tiket,
            'pelanggan' => $tiket->pelanggan,
            'objekWisata' => $tiket->objekWisata,
        ];

        $pdf = Pdf::loadView('pelanggan.tiket-pdf', $data);
        return $pdf->download('e-tiket-' . $tiket->ticket_code . '.pdf');
    }
    
    public function cancel($id)
    {
        $tiket = Tiket::findOrFail($id);
        
        if ($tiket->id_pelanggan !== Auth::guard('pelanggan')->user()->id_pelanggan || $tiket->status !== 'pending') {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk membatalkan tiket ini.');
        }

        $tiket->update(['status' => 'dibatalkan']);
        
        return redirect()->back()->with('success', 'Tiket berhasil dibatalkan.');
    }

    public function destroy($id)
    {
        $tiket = Tiket::findOrFail($id);
        
        if ($tiket->id_pelanggan !== Auth::guard('pelanggan')->user()->id_pelanggan) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus data ini.');
        }
        
        if ($tiket->bukti_pembayaran) {
            $imagePath = public_path('uploads/bukti_pembayaran/' . $tiket->bukti_pembayaran);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $tiket->delete();
        
        return redirect()->route('pelanggan.tiket-saya')->with('success', 'Data tiket berhasil dihapus dari histori.');
    }
}