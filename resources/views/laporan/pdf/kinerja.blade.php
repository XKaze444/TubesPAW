<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kinerja Pekerja - MiruPaw</title>

    <style>
        @page {
            margin: 32px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e2457;
        }

        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #3d4a9e;
            margin-bottom: 8px;
        }

        .header {
            border-bottom: 3px solid #3d4a9e;
            padding-bottom: 16px;
            margin-bottom: 22px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0 0 10px;
        }

        .header p {
            margin: 5px 0;
            color: #64748b;
        }

        .summary {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            margin-bottom: 20px;
        }

        .summary td {
            width: 25%;
            padding: 16px;
            border-radius: 8px;
        }

        .summary-label {
            font-size: 11px;
            font-weight: bold;
        }

        .summary-value {
            display: block;
            font-size: 24px;
            font-weight: bold;
            margin-top: 8px;
        }

        .purple {
            background: #e3e6ff;
            color: #3d4a9e;
        }

        .green {
            background: #dcfce7;
            color: #166534;
        }

        .orange {
            background: #ffedd5;
            color: #9a3412;
        }

        .yellow {
            background: #fff4ce;
            color: #926300;
        }

        .section-title {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            padding: 12px 10px;
            background: #3d4a9e;
            color: #ffffff;
            text-align: left;
        }

        .data-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #d9ddf2;
        }

        .data-table tbody tr:nth-child(even) {
            background: #f3f4fc;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .center {
            text-align: center !important;
        }

        .rating {
            color: #926300;
            font-weight: bold;
        }

        .muted {
            color: #64748b;
        }

        .footer {
            border-top: 1px solid #d9ddf2;
            margin-top: 24px;
            padding-top: 12px;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>

<body>

    {{-- Header --}}

    <div class="header">

        <div class="brand">MiruPaw</div>

        <h1>Laporan Kinerja Pekerja</h1>

        <p>
            Periode:
            {{ $dari->format('d/m/Y') }}
            sampai
            {{ $sampai->format('d/m/Y') }}
        </p>

        <p>
            Dicetak pada:
            {{ $generatedAt->format('d/m/Y H:i') }}
        </p>

    </div>

    {{-- Ringkasan Statistik --}}

    <table class="summary">
        <tr>

            <td class="purple">

                <span class="summary-label">
                    Total Pekerja
                </span>

                <span class="summary-value">
                    {{ $summary['total_workers'] }}
                </span>

            </td>

            <td class="green">

                <span class="summary-label">
                    Tiket Selesai
                </span>

                <span class="summary-value">
                    {{ $summary['completed_tickets'] }}
                </span>

            </td>

            <td class="orange">

                <span class="summary-label">
                    Total Ulasan
                </span>

                <span class="summary-value">
                    {{ $summary['total_reviews'] }}
                </span>

            </td>

            <td class="yellow">

                <span class="summary-label">
                    Rata-rata Rating
                </span>

                <span class="summary-value">
                    {{ $summary['average_rating'] !== null
                        ? number_format(
                            $summary['average_rating'],
                            2,
                            ',',
                            '.'
                        ) . ' / 5'
                        : '-' }}
                </span>

            </td>

        </tr>
    </table>

    {{-- Tabel Kinerja --}}

    <h2 class="section-title">
        Rincian Kinerja Pekerja
    </h2>

    <table class="data-table">

        <thead>

            <tr>
                <th width="5%">No.</th>
                <th width="35%">Nama Pekerja</th>
                <th class="center">Tiket Selesai</th>
                <th class="center">Jumlah Ulasan</th>
                <th class="center">Rata-rata Rating</th>
            </tr>

        </thead>

        <tbody>

            @forelse ($performances as $worker)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $worker['name'] }}</td>

                    <td class="center">
                        {{ $worker['completed_tickets'] }}
                    </td>

                    <td class="center">
                        {{ $worker['total_reviews'] }}
                    </td>

                    <td class="center">

                        @if ($worker['average_rating'] !== null)

                            <span class="rating">
                                {{ number_format(
                                    $worker['average_rating'],
                                    2,
                                    ',',
                                    '.'
                                ) }} / 5
                            </span>

                        @else

                            <span class="muted">
                                Belum ada rating
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="center">
                        Belum ada data pekerja.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Footer --}}

    <div class="footer">

        <p>
            Laporan ini dihasilkan secara otomatis
            oleh sistem MiruPaw.
        </p>

        <p>
            Tiket dihitung berdasarkan tanggal penyelesaian,
            sedangkan rating berdasarkan tanggal ulasan diberikan.
        </p>

    </div>

</body>
</html>