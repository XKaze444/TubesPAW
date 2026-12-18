@if ($revenue !== null)

    @php
        $chartMax = max(
            1,
            max($revenue['values']),
            $revenue['average']
        );

        $averagePercent = ($revenue['average'] / $chartMax) * 100;
    @endphp

    <section class="dashboard-section dr-section">

        {{-- Header --}}
        <div class="dashboard-section-heading">

            <div>
                <h2>Statistik Pendapatan</h2>
                <p>Ringkasan pendapatan dari transaksi yang sudah dibayar.</p>
            </div>

            <span class="dr-period">
                {{ $ranges[$range] }}
            </span>

        </div>

        {{-- Ringkasan Pendapatan --}}
        <div class="dr-summary">

            <article class="dr-stat dr-purple">

                <span class="dr-stat-label">
                    Total Pendapatan
                </span>

                <strong class="dr-stat-value">
                    Rp {{ number_format($revenue['total'], 0, ',', '.') }}
                </strong>

                <small>Total pembayaran diterima</small>

            </article>

            <article class="dr-stat dr-green">

                <span class="dr-stat-label">
                    {{ $revenue['average_label'] }}
                </span>

                <strong class="dr-stat-value">
                    Rp {{ number_format($revenue['average'], 0, ',', '.') }}
                </strong>

                <small>Rata-rata selama periode berjalan</small>

            </article>

            <article class="dr-stat dr-yellow">

                <span class="dr-stat-label">
                    Transaksi Dibayar
                </span>

                <strong class="dr-stat-value">
                    {{ $revenue['transactions'] }}
                </strong>

                <small>Jumlah tiket yang sudah dibayar</small>

            </article>

        </div>

        {{-- Grafik Pendapatan --}}
        <article class="dr-chart-card">

            <div class="dr-chart-header">
                <div>
                    <h3>Grafik Pendapatan</h3>
                    <p>Perbandingan pendapatan dengan rata-rata periode.</p>
                </div>

                <a href="{{ route('laporan.transaksi') }}"
                   class="dr-report-link">
                    Lihat Laporan
                </a>
            </div>

            @if ($revenue['transactions'] === 0)

                <div class="dr-empty">
                    <h4>Belum ada pendapatan</h4>
                    <p>Belum ada transaksi dibayar pada periode ini.</p>
                </div>

            @else

            <p class="dr-chart-scale">
                Skala grafik: Rp 0 -
                Rp {{ number_format($chartMax, 0, ',', '.') }}
            </p>
            
            <div class="dr-chart-scroll">

                    <div class="dr-chart"
                        style="--average: {{ $averagePercent }}%; --points: {{ count($revenue['values']) }}">

                        <div class="dr-plot">

                            {{-- Garis rata-rata --}}
                            <div class="dr-average-line"
                                 aria-hidden="true">
                            </div>

                            {{-- Batang Pendapatan --}}
                            @foreach ($revenue['values'] as $index => $value)

                                <div class="dr-bar-column">

                                    <div class="dr-bar-track">

                                        <div class="dr-bar"
                                             style="height: {{ ($value / $chartMax) * 100 }}%"
                                             title="{{ $revenue['labels'][$index] }}: Rp {{ number_format($value, 0, ',', '.') }}"
                                             aria-label="{{ $revenue['labels'][$index] }}: Rp {{ number_format($value, 0, ',', '.') }}">
                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        <div class="dr-chart-labels">

                            @foreach ($revenue['labels'] as $label)

                                <span>{{ $label }}</span>

                            @endforeach

                        </div>

                    </div>

                </div>

                {{-- Keterangan Grafik --}}
                <div class="dr-legend">

                    <span>
                        <i class="dr-legend-bar"></i>
                        Pendapatan
                    </span>

                    <span>
                        <i class="dr-legend-average"></i>

                        Rata-rata:
                        Rp {{ number_format($revenue['average'], 0, ',', '.') }}
                    </span>

                </div>

            @endif

        </article>

    </section>

@endif