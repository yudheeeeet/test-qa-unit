<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard Statistik</h1>
            <p class="text-muted mb-0">Ringkasan cepat untuk bahan demo QA.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total User</div>
                    <div class="display-6 fw-semibold">{{ $totalUsers }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Laporan</div>
                    {{-- BUG TRAINING: View membaca $totalReports, padahal controller mengirim $totalLaporans. --}}
                    <div class="display-6 fw-semibold">{{ $totalReports ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Laporan Hari Ini</div>
                    <div class="display-6 fw-semibold">{{ $reportsToday }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
