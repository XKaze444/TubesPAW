
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #26332e;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 20px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #dce5df;
            padding: 10px;
            width: 25%;
        }

        .summary strong {
            display: block;
            font-size: 14px;
            margin-top: 5px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        .data th {
            background: #e5eee9;
            text-align: left;
        }

        .data th, .data td {
            border: 1px solid #dce5df;
            padding: 7px;
        }

        .data tr:nth-child(even) {
            background: #f7faf8;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <h1>Laporan Transaksi</h1>
    <div class="subtitle">
        Periode:
        {{ $dari->format('d/m/Y') }}
        -
        {{ $sampai->format('d/m/Y') }}
    </div>

    <table class="summary">
        <tr>
            <td>
                Jumlah Transaksi
                <strong>{{ number_format($summary->jumlah, 0, ',', '.') }}</strong>
            </td>
            <td>
                Total Pendapatan
                <strong>Rp {{ number_format($summary->total, 0, ',', '.') }}</strong>
            </td>
            <td>
                Grooming
                <strong>Rp {{ number_format($summary->grooming, 0, ',', '.') }}</strong>
            </td>
            <td>
                Penitipan
                <strong>Rp {{ number_format($summary->penitipan, 0, ',', '.') }}</strong>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal Bayar</th>
                <th>Pemilik</th>
                <th>Jenis</th>
                <th>Layanan</th>
                <th>Harga Layanan</th>
                <th>Ongkir</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $t)
                <tr>
                    <td>{{ $t->code }}</td>
                    <td>{{ $t->paid_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                    <td>{{ $t->type->name }}</td>
                    <td>{{ $t->service->name ?? '-' }}</td>
                    <td>
                        Rp {{ number_format($t->total_price - $t->pickup_fee, 0, ',', '.') }}
                    </td>
                    <td>
                        Rp {{ number_format($t->pickup_fee, 0, ',', '.') }}
                    </td>
                    <td>
                        <strong>
                            Rp {{ number_format($t->total_price, 0, ',', '.') }}
                        </strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center">
                        Belum ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ $generatedAt->format('d/m/Y H:i') }}
    </div>

</body>
</html>
