@extends('adminlte::page')

@section('title', 'Event reports')

@section('content_header')
    <h1>Event reports</h1>
@stop

@section('content')
    @include('backend.partials.alerts')

    <p class="text-muted">
        Each event can have a <strong>Report</strong> button on its card in the Programme section of the homepage.
        Upload the report as a <strong>PDF</strong> and visitors read it in a view-only viewer – the pages are shown as pictures, with no
        download, print or copy. Or give a <strong>link</strong> (used only when there is no PDF).
        Tick <strong>Show in header menu</strong> to list a report under <strong>Reports</strong> in the website's top menu
        (newest event first). The tab can be moved or renamed in <a href="{{ route('menus.index') }}">Menus</a>; it hides itself when no report is ticked.
    </p>

    @foreach ($events as $event)
        @php
            $hasFile = $event->hasReportFile();
            $live = $event->reportLink();
        @endphp
        <div class="card card-outline {{ $live ? 'card-success' : 'card-secondary' }}">
            <div class="card-header d-flex flex-wrap align-items-center">
                <h3 class="card-title mr-2 mb-1">{{ $event->title }}</h3>
                <span class="text-muted small mr-2 mb-1">{{ $event->date ? \Carbon\Carbon::parse($event->date)->format('d M Y') : '' }}</span>
                @if ($live)
                    <span class="badge badge-success mb-1">Report button shown</span>
                    @if ($event->report_in_menu)
                        <span class="badge badge-info ml-1 mb-1">In header menu</span>
                    @endif
                @elseif ($event->report_visible)
                    <span class="badge badge-warning mb-1">Shown, but no PDF or link yet</span>
                @else
                    <span class="badge badge-secondary mb-1">No Report button</span>
                @endif
                @if ($event->published != '1')
                    <span class="badge badge-light ml-1 mb-1" title="Unpublished events are not on the homepage">event unpublished</span>
                @endif
            </div>
            <form action="{{ route('event-reports.update', $event) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-row">
                        <div class="col-lg-5 mb-3">
                            <label class="mb-1">Report PDF <span class="text-muted font-weight-normal">(view only, up to 25 MB)</span></label>
                            @if ($hasFile)
                                <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 6px">
                                    <span class="text-truncate" style="max-width: 260px" title="{{ $event->report_file_name }}">
                                        <i class="fas fa-file-pdf text-danger"></i> {{ $event->report_file_name ?: 'report.pdf' }}</span>
                                    <a href="{{ route('event.report', $event->slug) }}" target="_blank" rel="noopener" class="btn btn-xs btn-outline-primary">
                                        <i class="fas fa-eye"></i> Preview</a>
                                    <button type="submit" form="remove-report-{{ $event->id }}" class="btn btn-xs btn-outline-danger">Remove PDF</button>
                                </div>
                                <label class="small text-muted mb-0">Replace with a new PDF</label>
                            @endif
                            <input type="file" name="report_pdf" accept="application/pdf,.pdf" class="form-control-file">
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label class="mb-1" for="url_{{ $event->id }}">Link <span class="text-muted font-weight-normal">(optional, if no PDF)</span></label>
                            <input type="url" name="report_url" id="url_{{ $event->id }}" class="form-control" maxlength="500"
                                value="{{ $event->report_url }}" placeholder="https://...">
                            @if ($hasFile && $event->report_url)
                                <small class="form-text text-muted">The PDF is used while there is one; this link is the fallback.</small>
                            @endif
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="mb-1" for="label_{{ $event->id }}">Button text</label>
                            <input type="text" name="report_label" id="label_{{ $event->id }}" class="form-control" maxlength="40"
                                value="{{ $event->report_label }}" placeholder="Report">
                        </div>
                    </div>

                    @if ($hasFile)
                        <div class="form-group mb-2">
                            <label class="small mb-1">Link to share (opens the view-only report)</label>
                            <div class="input-group input-group-sm" style="max-width: 640px">
                                <input type="text" class="form-control" readonly value="{{ route('event.report', $event->slug) }}" id="share_{{ $event->id }}">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary" onclick="var i=document.getElementById('share_{{ $event->id }}');i.select();navigator.clipboard&&navigator.clipboard.writeText(i.value);this.textContent='Copied';">Copy</button>
                                </div>
                            </div>
                            @unless ($event->report_visible)
                                <small class="text-muted">While hidden, only signed-in admins can open it.</small>
                            @endunless
                        </div>
                    @endif

                    <div class="form-row align-items-center">
                        <div class="col-md-5 my-1">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="vis_{{ $event->id }}" name="report_visible" value="1" @checked($event->report_visible)>
                                <label class="custom-control-label" for="vis_{{ $event->id }}">Show the Report button on the website</label>
                            </div>
                        </div>
                        <div class="col-md-3 my-1">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="menu_{{ $event->id }}" name="report_in_menu" value="1" @checked($event->report_in_menu)>
                                <label class="custom-control-label" for="menu_{{ $event->id }}">Show in header menu</label>
                            </div>
                        </div>
                        <div class="col-md-4 my-1">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text">Reports &rsaquo;</span></div>
                                <input type="text" name="report_menu_label" class="form-control" maxlength="40" value="{{ $event->report_menu_label }}"
                                    placeholder="{{ $event->date ? \Carbon\Carbon::parse($event->date)->format('Y') : 'Menu label' }}" aria-label="Menu label">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center">
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    @if ($event->report_updated_at)
                        <span class="text-muted small ml-3">Last changed {{ $event->report_updated_at->diffForHumans() }}</span>
                    @endif
                </div>
            </form>
            @if ($hasFile)
                <form id="remove-report-{{ $event->id }}" action="{{ route('event-reports.remove-file', $event) }}" method="post"
                    onsubmit="return confirm('Remove the report PDF from {{ addslashes($event->title) }}?');">
                    @csrf
                    @method('delete')
                </form>
            @endif
        </div>
    @endforeach
@stop
