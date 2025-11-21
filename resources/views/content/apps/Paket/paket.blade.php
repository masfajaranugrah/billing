@extends('layouts/layoutMaster')

@section('title', 'Daftar Paket')

@section('vendor-style')
@vite([
  'resources/assets/vendor/libs/apex-charts/apex-charts.scss',
  'resources/assets/vendor/libs/swiper/swiper.scss'
])
@endsection

@section('page-style')
@vite(['resources/assets/vendor/scss/pages/cards-statistics.scss'])
@endsection

@section('vendor-script')
@vite([
  'resources/assets/vendor/libs/apex-charts/apexcharts.js',
  'resources/assets/vendor/libs/swiper/swiper.js'
])
@endsection

@section('page-script')
@vite(['resources/assets/js/cards-statistics.js'])
@endsection

@section('content')
<div class="row gy-6">

  @foreach($pakets as $paket)
    <div class="col-lg-3 col-md-6 col-sm-12">
      <div class="card h-100 shadow-sm border-0 rounded-4 position-relative overflow-hidden hover-zoom">
        <div class="card-body d-flex flex-column justify-content-between p-4">
          <div class="d-flex align-items-start mb-3">
            <div class="avatar me-3">
              <div class="avatar-initial bg-gradient-primary text-white rounded-3 shadow-sm">
                <i class="ri-folder-line ri-28px"></i>
              </div>
            </div>
            <div class="card-info">
              <h5 class="mb-2 fw-bold">{{ $paket->nama_paket }}</h5>
              <span class="badge text-black fw-bold bg-success mb-2">Rp. {{ number_format($paket->harga, 0, ',', '.') }}</span>
              <p class="mb-0 text-muted">Kecepatan: <strong>{{ $paket->kecepatan ?? '-' }} Mbps</strong></p>
            </div>
          </div>

          <div class="d-flex justify-content-between mt-auto gap-2">
            <!-- Edit Button -->
            <a href="{{ route('paket.edit', $paket->id) }}" class="btn btn-sm btn-outline-warning flex-grow-1 d-flex align-items-center justify-content-center gap-1">
              <i class="ri-edit-line"></i> Edit
            </a>

            <!-- Delete Button -->
            <form action="{{ route('paket.destroy', $paket->id) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Yakin ingin menghapus paket ini?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-1">
                <i class="ri-delete-bin-line"></i> Delete
              </button>
            </form>
          </div>
        </div>

        <!-- Decorative Overlay -->
        {{-- <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-to-top opacity-10"></div> --}}
      </div>
    </div>
  @endforeach

</div>

<style>
.hover-zoom:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.12);
  transition: all 0.3s ease-in-out;
}
.card-info h5 {
  font-size: 1.15rem;
}
.avatar-initial.bg-gradient-primary {
  background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
}
.btn-outline-warning:hover {
  background: #ffc107;
  color: #fff;
}
.btn-outline-danger:hover {
  background: #dc3545;
  color: #fff;
}
</style>
@endsection
