<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReportController extends Controller
{
    private function filters(Request $request): array
    {
        $today = CarbonImmutable::today();
        $input = [
            'type' => $request->query('type', 'bookings'),
            'from' => $request->query('from', $today->startOfMonth()->toDateString()),
            'to' => $request->query('to', $today->toDateString()),
        ];
        $validator = Validator::make($input, [
            'type' => ['required', 'in:bookings,payments,returns,fines'],
            'from' => ['required', 'date_format:Y-m-d'],
            'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ], [
            'to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);
        if ($validator->fails()) {
            throw (new ValidationException($validator))->redirectTo(route('admin.reports.index'));
        }
        $data = $validator->validated();

        $start = CarbonImmutable::parse($data['from'])->startOfDay();
        $end = CarbonImmutable::parse($data['to'])->startOfDay()->addDay();

        if ($end->gt($start->addDays(366))) {
            throw ValidationException::withMessages(['to' => 'Periode maksimal 366 hari.'])
                ->redirectTo(route('admin.reports.index'));
        }
        return [$data, $start, $end];
    }

    public function index(Request $request, ReportService $reports)
    {
        return $this->render($request, $reports, false);
    }

    public function print(Request $request, ReportService $reports)
    {
        return $this->render($request, $reports, true);
    }

    private function render(Request $request, ReportService $reports, bool $printMode)
    {
        [$filters, $start, $end] = $this->filters($request);
        $type = $filters['type'];
        $query = $reports->query($type, $start, $end);
        $summary = $reports->summary($type, $query);
        $total = $summary[0]['value'];
        $ordered = $query->orderByDesc($reports->idColumn($type));
        $rows = $printMode ? $ordered->limit(500)->get()
            : $ordered->paginate(20)->appends($filters);

        return response()->view('admin.reports.index', compact(
            'filters', 'type', 'reports', 'summary', 'rows', 'total', 'printMode'
        ))->header('Cache-Control', 'private, no-store');
    }

    public function export(Request $request, ReportService $reports)
    {
        [$filters, $start, $end] = $this->filters($request);
        $type = $filters['type'];
        $query = $reports->query($type, $start, $end);
        $filename = 'laporan-' . $type . '-' . $filters['from'] . '-' . $filters['to'] . '.csv';

        return response()->streamDownload(function () use ($query, $reports, $type) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM untuk Excel.
            fputcsv($out, $reports->columns($type), ';', '"', '');
            foreach ($query->lazyById(500, $reports->idColumn($type), 'id') as $record) {
                $cells = array_map(fn ($value) => $reports->csvCell($value), $reports->row($type, $record));
                fputcsv($out, $cells, ';', '"', '');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
