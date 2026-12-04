<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Admin > Events > Reports: per event, a view-only PDF and/or a link behind a "Report" button. */
class EventReportController extends Controller
{
    public function index()
    {
        $events = Service::orderByDesc('date')->orderByDesc('id')->get();

        return view('backend.event-reports.index', compact('events'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'report_label' => 'nullable|string|max:40',
            'report_menu_label' => 'nullable|string|max:40',
            'report_url' => 'nullable|url|max:500',
            'report_pdf' => 'nullable|file|mimes:pdf|max:25600',
        ], [
            'report_pdf.mimes' => 'The report must be a PDF file.',
            'report_pdf.max' => 'The PDF can be at most 25 MB.',
            'report_url.url' => 'The link must be a full web address, starting with https://',
        ]);

        if ($request->hasFile('report_pdf')) {
            $dir = storage_path('app/event-reports');
            File::ensureDirectoryExists($dir);
            $name = $service->id . '-' . Str::random(24) . '.pdf';
            $request->file('report_pdf')->move($dir, $name);
            $this->deleteFile($service);
            $service->report_file = $name;
            $service->report_file_name = Str::limit($request->file('report_pdf')->getClientOriginalName(), 250, '');
        }

        $service->report_label = trim((string) ($data['report_label'] ?? '')) ?: null;
        $service->report_url = $data['report_url'] ?? null;
        $service->report_visible = $request->boolean('report_visible');
        $service->report_in_menu = $request->boolean('report_in_menu');
        $service->report_menu_label = trim((string) ($data['report_menu_label'] ?? '')) ?: null;
        $service->report_updated_at = now();
        $service->save();

        if ($service->report_visible && ! $service->hasReportFile() && ! $service->report_url) {
            return back()->with('warning', 'Saved, but "' . $service->title . '" has no PDF or link yet, so no Report button is shown.');
        }

        return back()->with('success', 'Report for "' . $service->title . '" saved.'
            . ($service->report_visible ? '' : ' It is hidden – tick "Show on website" when it should appear.'));
    }

    public function removeFile(Service $service)
    {
        $this->deleteFile($service);
        $service->forceFill(['report_file' => null, 'report_file_name' => null, 'report_updated_at' => now()])->save();

        return back()->with('success', 'Report PDF removed from "' . $service->title . '".');
    }

    private function deleteFile(Service $service): void
    {
        if ($service->report_file && is_file($path = $service->reportPath())) {
            File::delete($path);
        }
    }
}
