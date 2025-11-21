@extends('layouts/layoutMaster')

@section('title', 'Tambah Pelanggan - Admin')

@section('vendor-style')
@vite([
    'resources/assets/vendor/libs/quill/typography.scss',
    'resources/assets/vendor/libs/select2/select2.scss',
    'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
    'resources/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.scss'
])
@endsection

@section('vendor-script')
@vite([
    'resources/assets/vendor/libs/select2/select2.js',
    'resources/assets/vendor/libs/flatpickr/flatpickr.js',
    'resources/assets/vendor/libs/moment/moment.js',
    'resources/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js'
])
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paketSelect = document.getElementById('paket_id');
    const hargaDisplay = document.getElementById('harga_display');
    const masaDisplay = document.getElementById('masa_display');
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalBerakhir = document.getElementById('tanggal_berakhir');
    const paketData = @json($paket);

    const formatDate = (date) => {
        const d = new Date(date);
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${d.getFullYear()}-${month}-${day}`;
    };

    const today = new Date();
    tanggalMulai.value = formatDate(today);

    function updateTanggalBerakhir(masaHari) {
        if (!masaHari) return tanggalBerakhir.value = '';
        const start = new Date(tanggalMulai.value);
        start.setDate(start.getDate() + parseInt(masaHari));
        tanggalBerakhir.value = formatDate(start);
    }

    paketSelect.addEventListener('change', () => {
        const selected = paketData.find(p => p.id == paketSelect.value);
        if (selected) {
            hargaDisplay.textContent = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(selected.harga);

            masaDisplay.textContent = `${selected.masa_pembayaran} Hari`;
            updateTanggalBerakhir(selected.masa_pembayaran);
        } else {
            hargaDisplay.textContent = '-';
            masaDisplay.textContent = '-';
            tanggalBerakhir.value = '';
        }
    });

    tanggalMulai.addEventListener('change', () => {
        const selected = paketData.find(p => p.id == paketSelect.value);
        if (selected) updateTanggalBerakhir(selected.masa_pembayaran);
    });
});
</script>

<script>
    // Preview foto KTP
    document.getElementById('foto_ktp').addEventListener('change', function() {
        const file = this.files[0];
        const preview = document.getElementById('preview_ktp');
        if (!file) {
            preview.style.display = 'none';
            return;
        }
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection

@section('content')
<div class="app-ecommerce">
    <form action="{{ route('pelanggan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6">
            <div>
                <h4 class="mb-1">Tambah Pelanggan Baru</h4>
                <p class="text-muted mb-0">Isi data pelanggan dan akun login dengan lengkap dan benar.</p>
            </div>
            <div class="d-flex gap-3">
                <a href="{{ route('pelanggan') }}" class="btn btn-label-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
            </div>
        </div>

        <div class="row">
            <div class="col-12">

                <!-- 🔐 Akun Login Pelanggan -->
                {{-- <div class="card mb-6 shadow-sm">
                    <div class="card-header bg-light mb-4">
                        <h5 class="card-title mb-0 fw-semibold text-dark">Akun Login Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="contoh: pelanggan@email.com">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" required placeholder="Minimal 6 karakter">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password">
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- 🧍 Informasi Pelanggan -->
                <div class="card mb-6 shadow-sm">
                    <div class="card-header bg-light mb-4">
                        <h5 class="card-title mb-0 fw-semibold text-dark">Informasi Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="no_ktp">Nomor KTP</label>
                                <input type="text" class="form-control" id="no_ktp" name="no_ktp">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="no_whatsapp">Nomor WhatsApp</label>
                                <input type="text" class="form-control" id="no_whatsapp" name="no_whatsapp">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="no_telp">Nomor Telepon</label>
                                <input type="text" class="form-control" id="no_telp" name="no_telp">
                            </div>
                        </div>

                        <h6 class="text-muted mt-4 mb-2">Alamat Lengkap</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="alamat_jalan" class="form-label">Jalan</label>
                                <input type="text" class="form-control" id="alamat_jalan" name="alamat_jalan">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="rt" class="form-label">RT</label>
                                <input type="text" class="form-control" id="rt" name="rt">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="rw" class="form-label">RW</label>
                                <input type="text" class="form-control" id="rw" name="rw">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="kode_pos" class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" id="kode_pos" name="kode_pos">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="desa" class="form-label">Desa</label>
                                <input type="text" class="form-control" id="desa" name="desa">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="kecamatan" class="form-label">Kecamatan</label>
                                <input type="text" class="form-control" id="kecamatan" name="kecamatan">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="kabupaten" class="form-label">Kabupaten</label>
                                <input type="text" class="form-control" id="kabupaten" name="kabupaten">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="provinsi" class="form-label">Provinsi</label>
                                <input type="text" class="form-control" id="provinsi" name="provinsi">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="deskripsi">Deskripsi (Opsional)</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>

                        <!-- Upload Foto KTP -->
                        <div class="mb-4">
                            <label class="form-label" for="foto_ktp">Upload Foto KTP</label>
                            <div class="input-group">
                                <input type="file" class="form-control" id="foto_ktp" name="foto_ktp" accept="image/*">
                                <label class="input-group-text" for="foto_ktp">Pilih</label>
                            </div>
                            <small class="text-muted">Format: JPG, PNG. Maks: 2MB.</small>
                            <div class="mt-3">
                                <img id="preview_ktp" src="#" alt="Preview Foto KTP" class="img-thumbnail" style="display:none; max-width: 200px;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🌐 Paket Internet -->
                <div class="card shadow-sm mb-6">
                    <div class="card-header bg-light mb-4">
                        <h5 class="card-title mb-0 fw-semibold text-dark">Paket Internet</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nomer_id" class="form-label">Nomor ID Pelanggan</label>
                                <input type="text" class="form-control" id="nomer_id" name="nomer_id" required>
                            </div>
                            <div class="col-md-6">
                                <label for="paket_id" class="form-label">Pilih Paket</label>
                                <select class="form-select" id="paket_id" name="paket_id" required>
                                    <option value="">-- Pilih Paket --</option>
                                    @foreach($paket as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_paket }} - {{ $p->kecepatan }} Mbps</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Harga</label>
                                <p id="harga_display" class="form-control bg-light">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Masa Aktif</label>
                                <p id="masa_display" class="form-control bg-light">-</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label for="tanggal_mulai" class="form-label">Tanggal Aktif</label>
                                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_berakhir" class="form-label">Tanggal Habis Kontrak</label>
                                <input type="date" class="form-control" id="tanggal_berakhir" name="tanggal_berakhir" required>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection
