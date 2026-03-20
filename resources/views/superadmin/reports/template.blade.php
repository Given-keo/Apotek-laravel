@extends("superadmin.layouts.app")
@section("content_title", $pageTitle ?? "Laporan")
@section("content")
<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ $pageTitle ?? "Laporan" }}</h4>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i>
            Halaman laporan ini sedang dalam pengembangan. Silakan gunakan laporan lain yang sudah tersedia.
        </div>
        <a href="{{ route('superadmin.reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Laporan
        </a>
    </div>
</div>
@endsection
