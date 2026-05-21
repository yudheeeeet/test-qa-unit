<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Laporan</h1>
            <p class="text-muted mb-0">Filter, tambah, dan export data laporan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.create') }}" class="btn btn-primary">Tambah Laporan</a>
            <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-outline-success">Export CSV</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form class="row g-3" method="GET" action="{{ route('reports.index') }}">
                <div class="col-md-3">
                    <label class="form-label" for="start_date">Tanggal Awal</label>
                    <input class="form-control" id="start_date" name="start_date" type="date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="end_date">Tanggal Akhir</label>
                    <input class="form-control" id="end_date" name="end_date" type="date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('reports.index') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Dibuat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>{{ $report->title }}</td>
                            <td><span class="badge text-bg-info">{{ str_replace('_', ' ', $report->status) }}</span></td>
                            <td>{{ $report->report_date->format('d M Y') }}</td>
                            <td>{{ $report->creator?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Tidak ada data laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reports->links() }}</div>
</x-app-layout>
