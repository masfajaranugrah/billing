@extends('layouts/layoutMaster')

@section('title', 'Buku Besar Laba')

@section('content')
<div class="row mb-4">
    <!-- Form Filter Tanggal -->
    <div class="col-md-4">
        <form action="" method="GET" class="d-flex gap-2">
            <input type="date" name="tanggal" class="form-control rounded" value="{{ request('tanggal', date('Y-m-d')) }}">
            <button class="btn btn-primary rounded" type="submit">Filter</button>
        </form>
    </div>
</div>

<div class="row mb-4">
    <!-- Ringkasan Laba -->
   <div class="row mb-4">
    <div class="col-md-12 d-flex gap-2 flex-wrap">
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'hari_ini']) }}"
           class="btn btn-outline-primary {{ request('periode','hari_ini') == 'hari_ini' ? 'active' : '' }}">Hari Ini</a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => '7_hari']) }}"
           class="btn btn-outline-primary {{ request('periode') == '7_hari' ? 'active' : '' }}">7 Hari</a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'bulan_ini']) }}"
           class="btn btn-outline-primary {{ request('periode') == 'bulan_ini' ? 'active' : '' }}">Bulan Ini</a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'tahun_ini']) }}"
           class="btn btn-outline-primary {{ request('periode') == 'tahun_ini' ? 'active' : '' }}">Tahun Ini</a>

        <!-- Custom -->
        <form action="" method="GET" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="periode" value="custom">
            <input type="date" name="tanggal_awal" class="form-control rounded"
                   value="{{ request('tanggal_awal', date('Y-m-01')) }}">
            <input type="date" name="tanggal_akhir" class="form-control rounded"
                   value="{{ request('tanggal_akhir', date('Y-m-t')) }}">
            <button class="btn btn-primary rounded" type="submit">Filter</button>
        </form>
    </div>
</div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Total Laba Keluar</h6>
                <h3 class="card-title fw-bold">Rp {{ number_format($totalKeluar,0,',','.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Saldo Bersih</h6>
                <h3 class="card-title fw-bold">Rp {{ number_format($saldoBersih,0,',','.') }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Gabungan Laba Masuk & Keluar -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold">Transaksi Laba ({{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }})</h6>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Keterangan</th>
                    <th>Jam</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $allTransactions = collect();
                    foreach($incomes as $i) {
                        $allTransactions->push([
                            'kode' => $i->kode,
                            'kategori' => $i->kategori,
                            'masuk' => $i->jumlah,
                            'keluar' => 0,
                            'keterangan' => $i->keterangan,
                            'jam' => \Carbon\Carbon::parse($i->tanggal_masuk)->format('H:i')
                        ]);
                    }
                    foreach($expenses as $e) {
                        $allTransactions->push([
                            'kode' => $e->kode,
                            'kategori' => $e->kategori,
                            'masuk' => 0,
                            'keluar' => $e->jumlah,
                            'keterangan' => $e->keterangan,
                            'jam' => \Carbon\Carbon::parse($e->tanggal_keluar)->format('H:i')
                        ]);
                    }
                    // Urut berdasarkan jam
                    $allTransactions = $allTransactions->sortBy('jam')->values();
                @endphp

                @forelse($allTransactions as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $t['kode'] }}</td>
                    <td>{{ $t['kategori'] }}</td>
                    <td>{{ $t['masuk'] ? 'Rp '.number_format($t['masuk'],0,',','.') : '-' }}</td>
                    <td>{{ $t['keluar'] ? 'Rp '.number_format($t['keluar'],0,',','.') : '-' }}</td>
                    <td>{{ $t['keterangan'] ?? '-' }}</td>
                    <td>{{ $t['jam'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Tidak ada transaksi untuk tanggal ini.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th>Rp {{ number_format($totalMasuk,0,',','.') }}</th>
                    <th>Rp {{ number_format($totalKeluar,0,',','.') }}</th>
                    <th colspan="2"></th>
                </tr>
                <tr>
                    <th colspan="3" class="text-end">Saldo Bersih</th>
                    <th colspan="4">Rp {{ number_format($saldoBersih,0,',','.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
