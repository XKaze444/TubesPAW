
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tiket</title>
    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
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
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .summary td {
            border: 1px solid #dce5df;
            padding: 8px;
            text-align: center;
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
            padding: 7px 5px;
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

    <h1>Laporan Tiket</h1>

    <div class="subtitle">
        Periode:
        {{ $dari->format('d/m/Y') }}
        -
        {{ $sampai->format('d/m/Y') }}

        @if ($status)
            | Status: {{ $status->name }}
        @endif
    </div>

    <table class="summary">
        <tr>
            <td>
                Total Tiket
                <strong>{{ $perStatus->sum() }}</strong>
            </td>

            @foreach ($perStatus as $key => $total)
                <td>
                    {{ $key }}
                    <strong>{{ $total }}</strong>
                </td>
            @endforeach
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Dibuat</th>
                <th>Pemilik</th>
                <th>Kucing</th>
                <th>Jenis</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Pembayaran</th>
                <th>Pekerja</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tickets as $t)
                <tr>
                    <td>{{ $t->code }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                    <td>{{ $t->cat->name ?? '-' }}</td>
                    <td>{{ $t->type->name }}</td>
                    <td>
                        {{ $t->isDijemput() ? 'Dijemput' : 'Antar sendiri' }}
                    </td>
                    <td>{{ $t->status->name }}</td>
                    <td>{{ $t->payment_status->label() }}</td>
                    <td>{{ $t->worker?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center">
                        Tidak ada tiket pada periode ini.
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
