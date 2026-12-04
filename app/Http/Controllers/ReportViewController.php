<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/**
 * The view-only report viewer. The PDF never has a public address: the page gets a
 * short-lived signed data link, the bytes come back scrambled with a key held in the
 * visitor's session, and the page draws each PDF page as a picture (no text to select).
 */
class ReportViewController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $service = $this->service($slug);
        $key = random_bytes(32);
        $request->session()->put('report_key.' . $service->id, base64_encode($key));

        return response()->view('frontend.report', [
            'service' => $service,
            'dataUrl' => URL::temporarySignedRoute('event.report.data', now()->addMinutes(10), ['slug' => $service->slug], false),
            'key' => base64_encode($key),
            'preview' => ! $service->report_visible,
        ])->withHeaders($this->privateHeaders());
    }

    public function data(Request $request, string $slug)
    {
        // only the viewer's own fetch() call – opening the link in a tab does not work
        abort_unless($request->header('X-Report-View') === '1', 404);
        $service = $this->service($slug);
        $key = base64_decode((string) $request->session()->get('report_key.' . $service->id), true);
        abort_unless($key && strlen($key) === 32, 403);

        $bytes = (string) file_get_contents($service->reportPath());
        $length = strlen($bytes);
        $scrambled = $bytes ^ substr(str_repeat($key, intdiv($length, 32) + 1), 0, $length);

        return response($scrambled, 200, $this->privateHeaders() + [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="report.bin"',
        ]);
    }

    /** Shown when the report is on; admins can preview a hidden one. */
    private function service(string $slug): Service
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        abort_unless($service->hasReportFile() && ($service->report_visible || auth()->check()), 404);

        return $service;
    }

    private function privateHeaders(): array
    {
        return [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'Pragma' => 'no-cache',
            'X-Robots-Tag' => 'noindex, nofollow, noarchive',
            'X-Content-Type-Options' => 'nosniff',
        ];
    }
}
