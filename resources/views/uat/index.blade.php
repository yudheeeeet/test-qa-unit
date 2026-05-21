<x-app-layout>
    <div class="mb-4">
        <h1 class="h3 mb-1">UAT Checklist</h1>
        <p class="text-muted mb-0">Daftar skenario untuk validasi user acceptance testing.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Modul</th>
                        <th>Skenario Pengujian</th>
                        <th>Hasil yang Diharapkan</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($checklists as $checklist)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $checklist->module }}</td>
                            <td>{{ $checklist->scenario }}</td>
                            <td>{{ $checklist->expected_result }}</td>
                            <td><span class="badge text-bg-{{ $checklist->status === 'PASS' ? 'success' : 'danger' }}">{{ $checklist->status }}</span></td>
                            <td>{{ $checklist->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
