<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Rekap</h2>
    </x-slot>

    @php
        $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <x-admin-nav />

            @if ($errors->any())
                <div class="dl-alert dl-alert-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <form method="GET" class="dl-filter px-4 sm:px-0">
                <label class="dl-muted">Dari <input type="date" name="from" value="{{ $f }}"></label>
                <label class="dl-muted">Sampai <input type="date" name="to" value="{{ $t }}"></label>
                <button type="submit" class="dl-btn dl-btn-sm">Tampilkan</button>
                <a href="{{ route('admin.report.export', ['from' => $f, 'to' => $t]) }}" class="dl-btn-ghost dl-btn-sm">Unduh CSV</a>
            </form>

            <div class="dl-stats px-4 sm:px-0">
                <div class="dl-stat"><span>Total pesanan</span><strong class="dl-gold-text">{{ $summary['orders'] }}</strong></div>
                <div class="dl-stat"><span>Selesai</span><strong class="dl-gold-text">{{ $summary['completed'] }}</strong></div>
                <div class="dl-stat"><span>Dibatalkan</span><strong class="dl-gold-text">{{ $summary['cancelled'] }}</strong></div>
                <div class="dl-stat"><span>Omzet (tidak termasuk batal)</span><strong class="dl-gold-text">{{ $rp($summary['revenue']) }}</strong></div>
                <div class="dl-stat"><span>Sudah dibayar</span><strong class="dl-gold-text">{{ $rp($summary['paid']) }}</strong></div>
                <div class="dl-stat"><span>Rata-rata per pesanan</span><strong class="dl-gold-text">{{ $rp($summary['average']) }}</strong></div>
                <div class="dl-stat"><span>Total diskon</span><strong class="dl-gold-text">{{ $rp($summary['discount']) }}</strong></div>
                <div class="dl-stat"><span>Pelanggan aktif</span><strong class="dl-gold-text">{{ $summary['customers'] }}</strong></div>
                <div class="dl-stat"><span>Poin dibagikan</span><strong class="dl-gold-text">{{ $points['earned'] }}</strong></div>
                <div class="dl-stat"><span>Poin dipakai</span><strong class="dl-gold-text">{{ $points['redeemed'] }}</strong></div>
            </div>

            <div class="dl-report-grid px-4 sm:px-0">
                <div>
                    <h2 class="dl-section-title dl-gold-text">Menu Terlaris</h2>
                    <div class="dl-table-wrap"><table class="dl-table">
                        <thead><tr><th>Menu</th><th>Terjual</th><th>Pendapatan</th></tr></thead>
                        <tbody>
                            @forelse ($topProducts as $row)
                                <tr><td>{{ $row->product_name }}</td><td>{{ $row->qty }}</td><td>{{ $rp($row->amount) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="dl-empty">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table></div>
                </div>

                <div>
                    <h2 class="dl-section-title dl-gold-text">Per Status</h2>
                    <div class="dl-table-wrap"><table class="dl-table">
                        <thead><tr><th>Status</th><th>Jumlah</th><th>Nilai</th></tr></thead>
                        <tbody>
                            @forelse ($byStatus as $row)
                                <tr><td>{{ \App\Models\Order::STATUS_LABELS[$row->status] ?? $row->status }}</td><td>{{ $row->total }}</td><td>{{ $rp($row->amount) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="dl-empty">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table></div>
                </div>

                <div>
                    <h2 class="dl-section-title dl-gold-text">Per Jenis Pesanan</h2>
                    <div class="dl-table-wrap"><table class="dl-table">
                        <thead><tr><th>Jenis</th><th>Jumlah</th><th>Omzet</th></tr></thead>
                        <tbody>
                            @forelse ($byType as $row)
                                <tr><td>{{ \App\Models\Order::TYPE_LABELS[$row->order_type] ?? $row->order_type }}</td><td>{{ $row->total }}</td><td>{{ $rp($row->amount) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="dl-empty">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table></div>
                </div>

                <div>
                    <h2 class="dl-section-title dl-gold-text">Per Metode Bayar</h2>
                    <div class="dl-table-wrap"><table class="dl-table">
                        <thead><tr><th>Metode</th><th>Status</th><th>Jumlah</th><th>Nilai</th></tr></thead>
                        <tbody>
                            @forelse ($byPayment as $row)
                                <tr>
                                    <td>{{ \App\Models\Payment::METHOD_LABELS[$row->method] ?? $row->method }}</td>
                                    <td>{{ \App\Models\Payment::STATUS_LABELS[$row->status] ?? $row->status }}</td>
                                    <td>{{ $row->total }}</td><td>{{ $rp($row->amount) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="dl-empty">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table></div>
                </div>
            </div>

            <div class="px-4 sm:px-0">
                <h2 class="dl-section-title dl-gold-text">Per Hari</h2>
                <div class="dl-table-wrap"><table class="dl-table">
                    <thead><tr><th>Tanggal</th><th>Jumlah pesanan</th><th>Omzet</th></tr></thead>
                    <tbody>
                        @forelse ($daily as $row)
                            <tr><td>{{ \Illuminate\Support\Carbon::parse($row->day)->format('d/m/Y') }}</td><td>{{ $row->total }}</td><td>{{ $rp($row->amount) }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="dl-empty">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</x-app-layout>
