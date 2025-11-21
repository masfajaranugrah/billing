@extends('layouts/layoutMaster')

@section('title', 'Daftar Tagihan')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
<script>
navigator.serviceWorker.register('/service-worker.js')
.then(registration => registration.pushManager.subscribe({
    userVisibleOnly: true,
    applicationServerKey: '<VAPID_PUBLIC_KEY>'
}))
.then(subscription => fetch('/save-subscription', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify(subscription)
}));

</script>

<script>
  OneSignal.on('subscriptionChange', async function (isSubscribed) {
    if (isSubscribed) {
        const playerId = await OneSignal.getUserId();

        await fetch("/pelanggan/save-player-id", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                player_id: playerId,
                nomer_id: "{{ auth('customer')->user()->nomer_id }}"
            }),
        });
    }
});

</script>

<script>
async function fetchTagihan() {
    try {
        const res = await fetch('/customer/tagihan/json');
        const contentType = res.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {
            const text = await res.text();
            console.error('Response is not JSON!', text);
            return;
        }

        const data = await res.json();
        console.log(data.data);
    } catch (error) {
        console.error(error);
    }
}

fetchTagihan();

</script>
@endsection

@section('content')
<div class="container py-5">
  <div class="text-center mb-4">
    <h4 class="fw-bold text-primary">🧾 Daftar Tagihan Anda</h4>
    <p class="text-muted mb-0">Berikut adalah daftar tagihan berdasarkan akun pelanggan Anda.</p>
  </div>

  @forelse($tagihans as $tagihan)
    @php
        $pelanggan = $tagihan->pelanggan ?? null;
        $paket = $tagihan->paket ?? null;
    @endphp

    <div class="card shadow-sm mb-4 border border-primary-subtle">
      <div class="card-header bg-light border-bottom text-center py-3">
        <h5 class="fw-semibold mb-0 text-dark">INVOICE TAGIHAN</h5>
        <small class="text-muted">PT. Jernih Multi Komunikasi - Internet Service Provider</small>
      </div>

      <div class="card-body px-4 py-3">
        <div class="row mb-3">
          <div class="col-md-6">
            <p class="mb-1"><strong>No. ID:</strong> {{ $pelanggan->nomer_id ?? '-' }}</p>
            <p class="mb-1"><strong>Nama Pelanggan:</strong> {{ $pelanggan->nama_lengkap ?? '-' }}</p>
          </div>
          <div class="col-md-6 text-md-end">
            <p class="mb-1"><strong>Tanggal Invoice:</strong>
              {{ $tagihan->tanggal_mulai ? \Carbon\Carbon::parse($tagihan->tanggal_mulai)->format('d M Y') : '-' }}
            </p>
            <p class="mb-1"><strong>Jatuh Tempo:</strong>
              {{ $tagihan->tanggal_berakhir ? \Carbon\Carbon::parse($tagihan->tanggal_berakhir)->format('d M Y') : '-' }}
            </p>
          </div>
        </div>

        <hr>

        <div class="text-center my-3">
          <p class="fw-semibold mb-1">Tagihan Periode Bulan
            {{ $tagihan->tanggal_berakhir ? \Carbon\Carbon::parse($tagihan->tanggal_berakhir)->translatedFormat('F Y') : '-' }}
          </p>
          <h4 class="fw-bold text-danger mb-0">
            Rp {{ number_format($paket->harga ?? 0, 0, ',', '.') }}
          </h4>
        </div>

        <hr>

        <div class="d-flex justify-content-between mb-2">
          <p class="fw-semibold mb-0">Total Tagihan:</p>
          <p class="fw-bold text-primary mb-0">
            Rp {{ number_format($paket->harga ?? 0, 0, ',', '.') }}
          </p>
        </div>

        <p><strong>Terbilang:</strong>
          {{ ucwords(\NumberFormatter::create('id_ID', \NumberFormatter::SPELLOUT)->format($paket->harga ?? 0)) }} Rupiah
        </p>

        <hr>

        <div class="mb-3">
          <p class="fw-semibold mb-1">Rekening Pembayaran (a.n. PT Jernih Multi Komunikasi):</p>
          <ul class="list-unstyled ms-2">
            <li>🏦 <strong>Bank Mandiri</strong> : 13800-1801-8023</li>
            <li>🏦 <strong>Bank BRI</strong> : 00350-1001-548-569</li>
            <li>🏦 <strong>Bank Jateng</strong> : 1009009490</li>
          </ul>
          <p class="mb-0">💬 <strong>Konfirmasi Pembayaran:</strong> WA : 0813-2920-4199</p>
        </div>

        <div class="text-center mt-4">
          @if($tagihan->status_pembayaran === 'lunas')
            <span class="badge bg-success px-3 py-2">LUNAS</span>
          @elseif($tagihan->status_pembayaran === 'proses_verifikasi')
            <span class="badge bg-warning text-dark px-3 py-2">MENUNGGU VERIFIKASI</span>
          @else
            <span class="badge bg-danger px-3 py-2">BELUM BAYAR</span>
          @endif
        </div>

        {{-- Upload bukti pembayaran --}}
        @if($tagihan->status !== 'lunas')
          <div class="text-center mt-4">
            <button class="btn btn-outline-primary btn-sm upload-btn"
              data-id="{{ $tagihan->id }}"
              data-url="{{ route('customer.tagihan.update', $tagihan->id) }}">
              📤 Upload Bukti Pembayaran
            </button>
          </div>
        @endif
      </div>
    </div>
  @empty
    <div class="alert alert-info text-center shadow-sm">
      <strong>Belum ada tagihan</strong> untuk akun Anda saat ini.
    </div>
  @endforelse
</div>

{{-- SweetAlert Upload Handler --}}
<script>
document.querySelectorAll('.upload-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const uploadUrl = btn.dataset.url;

        Swal.fire({
            title: 'Upload Bukti Pembayaran',
            text: 'Unggah bukti transfer pembayaran Anda.',
            icon: 'info',
            input: 'file',
            inputAttributes: {
                accept: 'image/*,application/pdf',
                'aria-label': 'Unggah bukti pembayaran (JPG, PNG, PDF)'
            },
            showCancelButton: true,
            confirmButtonText: 'Kirim',
            cancelButtonText: 'Batal',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const inputFile = Swal.getInput();
                if (!inputFile.files || inputFile.files.length === 0) {
                    Swal.showValidationMessage('Anda harus memilih file terlebih dahulu!');
                    return false;
                }
                const file = inputFile.files[0];
                const formData = new FormData();
                formData.append('bukti_pembayaran', file);
                formData.append('_method', 'PUT');

                return fetch(uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) throw new Error(data.message || 'Gagal upload file');
                    return data;
                })
                .catch(err => {
                    Swal.showValidationMessage(`Gagal upload: ${err.message}`);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire('Berhasil!', 'Bukti pembayaran berhasil diupload. Admin akan memverifikasi.', 'success')
                    .then(() => location.reload());
            }
        });
    });
});

</script>
@endsection
