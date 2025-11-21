@extends('layouts/layoutMaster')

@section('title', 'Daftar Tagihan')

@section('vendor-style')
@vite([
    'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'
])
@endsection

@section('vendor-script')
@vite([
    'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'
])
@endsection

@section('content')
<div class="container py-5">
  <div class="text-center mb-4">
    <h4 class="fw-bold text-primary">🧾 Daftar Tagihan Anda</h4>
    <p class="text-muted mb-0">Berikut daftar tagihan lengkap Anda beserta kwitansi.</p>
  </div>

  <table id="tagihanTable" class="table table-striped table-bordered nowrap" style="width:100%">
    <thead class="table-primary">
      <tr>
        <th>No</th>
        <th>No. ID</th>
        <th>Nama Pelanggan</th>
        <th>Paket</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Berakhir</th>
        <th>Jumlah</th>
        <th>Status</th>
        <th>Kwitansi</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($tagihans as $index => $tagihan)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $tagihan->pelanggan->nomer_id ?? '-' }}</td>
          <td>{{ $tagihan->pelanggan->nama_lengkap ?? '-' }}</td>
          <td>{{ $tagihan->paket->nama ?? '-' }}</td>
          <td>{{ $tagihan->tanggal_mulai ? \Carbon\Carbon::parse($tagihan->tanggal_mulai)->format('d M Y') : '-' }}</td>
          <td>{{ $tagihan->tanggal_berakhir ? \Carbon\Carbon::parse($tagihan->tanggal_berakhir)->format('d M Y') : '-' }}</td>
          <td>Rp {{ number_format($tagihan->paket->harga ?? 0, 0, ',', '.') }}</td>
          <td>
            @if($tagihan->status_pembayaran === 'lunas')
              <span class="badge bg-success">LUNAS</span>
            @elseif($tagihan->status_pembayaran === 'proses_verifikasi')
              <span class="badge bg-warning text-dark">MENUNGGU VERIFIKASI</span>
            @else
              <span class="badge bg-danger">BELUM BAYAR</span>
            @endif
          </td>
  <td>
    @if($tagihan->status_pembayaran === 'lunas'
        && $tagihan->kwitansi
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($tagihan->kwitansi))
        <a href="{{ \Illuminate\Support\Facades\Storage::url($tagihan->kwitansi) }}" target="_blank" class="btn btn-sm btn-outline-primary">
            📄 Lihat Kwitansi
        </a>
    @else
        -
    @endif
</td>


          <td>
            @if($tagihan->status_pembayaran !== 'lunas')
              <button class="btn btn-sm btn-outline-primary upload-btn"
                      data-id="{{ $tagihan->id }}"
                      data-url="{{ route('customer.tagihan.update', $tagihan->id) }}">
                📤 Upload
              </button>
            @else
              -
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- DataTables & SweetAlert --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#tagihanTable').DataTable({
        responsive: true,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        order: [[4, 'desc']] // default sort by Tanggal Mulai
    });

    // Upload handler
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
                    'aria-label': 'Unggah bukti pembayaran'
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
                    .catch(err => Swal.showValidationMessage(`Gagal upload: ${err.message}`));
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then(result => {
                if (result.isConfirmed) {
                    Swal.fire('Berhasil!', 'Bukti pembayaran berhasil diupload.', 'success')
                        .then(() => location.reload());
                }
            });
        });
    });
});
</script>
@endsection
