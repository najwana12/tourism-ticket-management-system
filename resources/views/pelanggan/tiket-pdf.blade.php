<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Tiket PariwisataKu</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }
        .ticket-container {
            border: 2px solid #007bff;
            padding: 20px;
            max-width: 600px;
            margin: 20px auto;
            border-radius: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #007bff;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .info-table td:first-child {
            font-weight: bold;
            background-color: #f8f9fa;
            width: 30%;
        }
        .status {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
            border: 2px solid #28a745;
            padding: 10px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="header">
            <h1>E-TIKET PARIWISATAKU</h1>
            <p>Harap tunjukkan e-tiket ini saat kedatangan</p>
        </div>

        <table class="info-table">
            <tr>
                <td>Kode Tiket</td>
                <td>{{ $tiket->ticket_code }}</td>
            </tr>
            <tr>
                <td>Nomor Invoice</td>
                <td>{{ $tiket->invoice_number }}</td>
            </tr>
            <tr>
                <td>Nama Pelanggan</td>
                <td>{{ $pelanggan->nama }}</td>
            </tr>
            <tr>
                <td>Email Pelanggan</td>
                <td>{{ $pelanggan->email }}</td>
            </tr>
            <tr>
                <td>Objek Wisata</td>
                <td>{{ $objekWisata->nama }}</td>
            </tr>
            <tr>
                <td>Tanggal Kunjungan</td>
                <td>{{ \Carbon\Carbon::parse($tiket->tanggal_kunjungan)->locale('id')->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td>Jumlah Tiket</td>
                <td>{{ $tiket->jumlah_tiket }} Tiket</td>
            </tr>
            <tr>
                <td>Total Harga</td>
                <td><strong>Rp. {{ number_format($tiket->total_harga, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <div class="status">
            STATUS: LUNAS
        </div>

        <div class="footer">
            <p>Ini adalah dokumen e-tiket yang sah. Dicetak pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }}.</p>
        </div>
    </div>
</body>
</html>