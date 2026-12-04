@extends('frontend.layouts.app')
@section('title', $service->reportLabel() . ' - ' . $service->title)
@section('description', $service->reportLabel() . ' - ' . $service->title)
@section('content')
    <section class="page-title"
        style="background-image: url({{ asset('public/assets/images/background/bread2.webp') }}); background-size: cover; background-position: center;">
        <div class="auto-container">
            <h1>{{ $service->reportLabel() }}</h1>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>{{ $service->title }}</li>
            </ul>
        </div>
    </section>

    <section class="ob-report">
        <div class="auto-container">
            @if ($preview)
                <div class="alert alert-warning">Admin preview – this report is hidden from visitors.</div>
            @endif
            <div class="ob-report__bar">
                <strong class="ob-report__title">{{ $service->title }}</strong>
                <span class="ob-report__pages" id="rPages">Loading…</span>
                <span class="ob-report__zoom">
                    <button type="button" id="rOut" aria-label="Zoom out">&minus;</button>
                    <span id="rZoom">100%</span>
                    <button type="button" id="rIn" aria-label="Zoom in">+</button>
                </span>
            </div>
            <div class="ob-report__view" id="rView" aria-label="Report pages">
                <div class="ob-report__msg" id="rMsg">Loading the report…</div>
            </div>
            <p class="ob-report__note">View only &ndash; this report cannot be downloaded, printed or copied.</p>
        </div>
    </section>
    <div class="ob-report__noprint">Printing this report is not allowed.</div>
@stop

@section('js')
    <style>
        .ob-report { padding: 40px 0 70px; background: #f7f7fb; }
        .ob-report__bar { position: sticky; top: 0; z-index: 5; display: flex; align-items: center; flex-wrap: wrap; gap: 8px 16px;
            background: #fff; border: 1px solid #e6e6ef; border-radius: 10px; padding: 10px 16px; margin-bottom: 16px; }
        .ob-report__title { flex: 1 1 auto; color: #1f1f2e; }
        .ob-report__pages { color: #666; font-size: 14px; }
        .ob-report__zoom { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; color: #444; }
        .ob-report__zoom button { width: 32px; height: 32px; border: 1px solid #dcdce6; border-radius: 8px; background: #fff; font-size: 18px; line-height: 1; }
        .ob-report__view { overflow-x: auto; user-select: none; -webkit-user-select: none; -webkit-touch-callout: none; }
        .ob-report__page { position: relative; margin: 0 auto 16px; background: #fff; box-shadow: 0 2px 10px rgba(20, 20, 43, .10); }
        .ob-report__page canvas { display: block; width: 100%; height: 100%; pointer-events: none; }
        /* a clear layer over each page: right-click / long-press hits this, not the picture */
        .ob-report__page::after { content: ""; position: absolute; inset: 0; }
        .ob-report__msg { text-align: center; color: #666; padding: 60px 16px; }
        .ob-report__note { text-align: center; color: #888; font-size: 13px; margin: 8px 0 0; }
        .ob-report__noprint { display: none; }
        @media print {
            body * { visibility: hidden !important; }
            .ob-report__noprint, .ob-report__noprint * { visibility: visible !important; }
            .ob-report__noprint { display: block; position: fixed; top: 40%; left: 0; right: 0; text-align: center; font-size: 22px; }
        }
    </style>
    <script src="{{ asset('public/assets/vendor/pdfjs/pdf.min.js') }}"></script>
    <script>
        (function() {
            var view = document.getElementById('rView');
            var msg = document.getElementById('rMsg');
            var pagesText = document.getElementById('rPages');
            var zoomText = document.getElementById('rZoom');
            var pdf = null, zoom = 1, slots = [], observer = null;

            // no saving, printing, copying or view-source shortcuts; no right-click or dragging
            document.addEventListener('contextmenu', function(e) { e.preventDefault(); });
            document.addEventListener('dragstart', function(e) { e.preventDefault(); });
            document.addEventListener('copy', function(e) { e.preventDefault(); });
            document.addEventListener('keydown', function(e) {
                var k = (e.key || '').toLowerCase();
                if ((e.ctrlKey || e.metaKey) && ['s', 'p', 'c', 'a', 'u'].indexOf(k) !== -1) { e.preventDefault(); e.stopPropagation(); }
                if ((e.ctrlKey || e.metaKey) && e.shiftKey && ['i', 'j', 'c', 's'].indexOf(k) !== -1) { e.preventDefault(); }
                if (k === 'f12' || k === 'printscreen') { e.preventDefault(); }
            }, true);
            window.addEventListener('beforeprint', function() { view.style.display = 'none'; });
            window.addEventListener('afterprint', function() { view.style.display = ''; });

            if (!window.pdfjsLib) { msg.textContent = 'The report viewer could not load. Please refresh the page.'; return; }
            pdfjsLib.GlobalWorkerOptions.workerSrc = @json(asset('public/assets/vendor/pdfjs/pdf.worker.min.js'));

            var key = Uint8Array.from(atob(@json($key)), function(c) { return c.charCodeAt(0); });

            fetch(@json($dataUrl), { headers: { 'X-Report-View': '1' }, credentials: 'same-origin', cache: 'no-store' })
                .then(function(r) { if (!r.ok) { throw new Error(r.status); } return r.arrayBuffer(); })
                .then(function(buf) {
                    var bytes = new Uint8Array(buf);
                    for (var i = 0; i < bytes.length; i++) { bytes[i] ^= key[i % 32]; }
                    return pdfjsLib.getDocument({
                        data: bytes,
                        standardFontDataUrl: @json(asset('public/assets/vendor/pdfjs/standard_fonts') . '/'),
                        isEvalSupported: false
                    }).promise;
                })
                .then(function(doc) {
                    pdf = doc;
                    pagesText.textContent = doc.numPages + (doc.numPages === 1 ? ' page' : ' pages');
                    return doc.getPage(1);
                })
                .then(function(first) {
                    var vp = first.getViewport({ scale: 1 });
                    view.removeChild(msg);
                    for (var n = 1; n <= pdf.numPages; n++) {
                        var slot = document.createElement('div');
                        slot.className = 'ob-report__page';
                        slot.dataset.page = n;
                        slot.dataset.ratio = vp.height / vp.width;
                        view.appendChild(slot);
                        slots.push(slot);
                    }
                    layout();
                    observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(en) { if (en.isIntersecting) { draw(en.target); } });
                    }, { rootMargin: '600px 0px' });
                    slots.forEach(function(s) { observer.observe(s); });
                })
                .catch(function() {
                    msg.textContent = 'The report could not be opened. Please refresh the page to try again.';
                });

            function width() { return Math.min(view.clientWidth, 1000) * zoom; }

            function layout() {
                var w = width();
                slots.forEach(function(s) {
                    s.style.width = w + 'px';
                    s.style.height = (w * parseFloat(s.dataset.ratio)) + 'px';
                });
            }

            function draw(slot) {
                var w = width();
                if (slot.dataset.drawn === String(w) || slot.dataset.busy) { return; }
                slot.dataset.busy = '1';
                pdf.getPage(parseInt(slot.dataset.page, 10)).then(function(page) {
                    var base = page.getViewport({ scale: 1 });
                    var dpr = Math.min(window.devicePixelRatio || 1, 2);
                    var vp = page.getViewport({ scale: (w / base.width) * dpr });
                    slot.dataset.ratio = base.height / base.width;
                    slot.style.height = (w * base.height / base.width) + 'px';
                    var canvas = document.createElement('canvas');
                    canvas.width = Math.floor(vp.width);
                    canvas.height = Math.floor(vp.height);
                    return page.render({ canvasContext: canvas.getContext('2d'), viewport: vp }).promise.then(function() {
                        slot.innerHTML = '';
                        slot.appendChild(canvas);
                        slot.dataset.drawn = String(w);
                    });
                }).catch(function() {}).then(function() { delete slot.dataset.busy; });
            }

            function setZoom(z) {
                zoom = Math.max(0.6, Math.min(2.5, Math.round(z * 10) / 10));
                zoomText.textContent = Math.round(zoom * 100) + '%';
                if (!slots.length) { return; }
                layout();
                slots.forEach(function(s) {
                    var r = s.getBoundingClientRect();
                    if (r.bottom > -600 && r.top < window.innerHeight + 600) { draw(s); }
                });
            }
            document.getElementById('rIn').addEventListener('click', function() { setZoom(zoom + 0.2); });
            document.getElementById('rOut').addEventListener('click', function() { setZoom(zoom - 0.2); });
            var t = null;
            window.addEventListener('resize', function() { clearTimeout(t); t = setTimeout(function() { setZoom(zoom); }, 250); });
        })();
    </script>
@stop
