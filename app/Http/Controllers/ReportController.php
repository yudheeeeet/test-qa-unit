<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reports = $this->filteredReports($request)->latest()->paginate(10)->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'statuses' => ['open', 'in_progress', 'closed'],
        ]);
    }

    public function create(): View
    {
        return view('reports.create', [
            'statuses' => ['open', 'in_progress', 'closed'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // BUG TRAINING: Validasi title terlalu pendek sehingga input laporan normal sering gagal.
            'title' => ['required', 'string', 'max:5'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['open', 'in_progress', 'closed'])],
            'report_date' => ['required', 'date'],
        ]);

        $data['created_by'] = $request->user()->id;
        Report::create($data);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'reports-'.now()->format('Ymd-His').'.csv';

        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Judul', 'Status', 'Tanggal Laporan', 'Dibuat Oleh']);

            // BUG TRAINING: Data laporan tidak ditulis ke CSV sehingga export hanya berisi header.

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function filteredReports(Request $request)
    {
        return Report::query()
            ->with('creator')
            ->when($request->filled('start_date'), function ($query) use ($request) {
                // BUG TRAINING: Filter memakai created_at, bukan report_date.
                $query->whereDate('created_at', '>=', $request->start_date);
            })
            ->when($request->filled('end_date'), function ($query) use ($request) {
                // BUG TRAINING: Filter memakai tanggal awal untuk batas akhir.
                $query->whereDate('created_at', '<=', $request->start_date);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            });
    }
}
