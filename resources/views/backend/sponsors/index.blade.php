@extends('adminlte::page')

@section('title', 'Sponsors & Exhibitors')

@section('content_header')
    <h1>Sponsors &amp; Exhibitors</h1>
@stop

@section('content')
    @include('backend.partials.alerts')

    {{-- one year at a time --}}
    <div class="d-flex flex-wrap align-items-center mb-3">
        <ul class="nav nav-pills mr-3 mb-2">
            @foreach ($years as $y)
                <li class="nav-item">
                    <a class="nav-link {{ ! $showUntagged && $year && $year->id === $y->id ? 'active' : '' }}"
                        href="{{ route('sponsors.index', ['year' => $y->id]) }}">{{ $y->year }}</a>
                </li>
            @endforeach
            @if ($untagged)
                <li class="nav-item">
                    <a class="nav-link {{ $showUntagged ? 'active' : '' }}" href="{{ route('sponsors.index', ['year' => 'none']) }}">
                        No year set <span class="badge badge-warning">{{ $untagged }}</span></a>
                </li>
            @endif
            <li class="nav-item"><a class="nav-link text-muted" href="{{ route('editions.index') }}" title="Add or manage years">+ Year</a></li>
        </ul>
        <form method="get" class="mb-2 ml-auto" style="min-width: 260px">
            <input type="hidden" name="year" value="{{ $showUntagged ? 'none' : $year?->id }}">
            <div class="input-group input-group-sm">
                <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search logos by name…">
                <div class="input-group-append"><button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button></div>
            </div>
        </form>
    </div>

    @if ($years->isEmpty())
        <div class="alert alert-warning">Add a year in <a href="{{ route('editions.index') }}">Years</a> before adding logos.</div>
    @endif

    @include('backend.partials.bulk-bar', [
        'formId' => 'bulkSponsors', 'action' => route('sponsors.bulk'), 'years' => $years, 'noun' => 'logo', 'canCopy' => true,
    ])

    <p class="text-muted mb-2">
        Showing <strong>{{ $showUntagged ? 'logos with no year' : ($year ? $year->year : 'all') }}</strong>{{ $q ? ' matching “' . $q . '”' : '' }}.
        The Sponsors page and the homepage show the newest year that has logos; Exhibitors is one of the groups.
        Logos appear in the groups below, in this order.
        <strong>Drag</strong> a group by its <i class="fas fa-grip-vertical"></i> handle, or drag a logo within or between groups;
        the new order saves automatically. The section heading is edited in
        <a href="{{ route('page-content.edit', 'home.sponsors') }}">Page Content</a>.
    </p>
    <p class="text-muted mb-2">
        <i class="fas fa-eye"></i> Each tile shows the logo exactly as its card looks on the website (every logo uses the same card size).
        Click a logo or <strong>Edit</strong> to zoom it, trim empty edges or replace the image.
        @if ($year && ! $showUntagged)
            <a href="{{ route('sponsors', $year->year) }}" target="_blank" rel="noopener" class="ml-1">View the {{ $year->year }} Sponsors page <i class="fas fa-external-link-alt small"></i></a>
        @endif
    </p>
    <div id="orderStatus" class="small mb-3 text-muted">{!! $q ? 'Clear the search to drag logos into a new order.' : '&nbsp;' !!}</div>

    <div id="groupList" class="{{ $q ? 'no-drag' : '' }}">
        @forelse ($groups as $group)
            <div class="card card-outline {{ $group->is_active ? 'card-primary' : 'card-secondary' }} sponsor-group"
                data-group-id="{{ $group->id }}">
                <div class="card-header">
                    <form action="{{ route('sponsors.groups.update', $group) }}" method="post" class="form-row align-items-center">
                        @csrf
                        <div class="col-auto">
                            <span class="drag-handle group-handle" title="Drag to reorder groups" draggable="true">
                                <i class="fas fa-grip-vertical"></i>
                            </span>
                        </div>
                        <div class="col-md-4 col-sm-6 my-1">
                            <input type="text" name="title" class="form-control form-control-sm font-weight-bold"
                                value="{{ $group->title }}" required maxlength="100" aria-label="Group title">
                        </div>
                        <div class="col-md-2 col-sm-6 my-1">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend"><span class="input-group-text">#</span></div>
                                <input type="text" name="slug" class="form-control" value="{{ $group->slug }}"
                                    maxlength="100" title="Page anchor, e.g. /#exhibitors" aria-label="Anchor">
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6 my-1">
                            <select name="logo_size" class="form-control form-control-sm" aria-label="Layout" title="Logos are the same size in every group; this decides whether the group starts its own row">
                                @foreach (\App\Models\SponsorGroup::SIZES as $size => $info)
                                    @continue(!empty($info['hidden']))
                                    <option value="{{ $size }}" @selected($group->logo_size === $size || ($size === 'small' && $group->logo_size === 'medium'))>{{ $info['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto my-1">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="g_active_{{ $group->id }}"
                                    name="is_active" value="1" @checked($group->is_active)>
                                <label class="custom-control-label" for="g_active_{{ $group->id }}">Show</label>
                            </div>
                        </div>
                        <div class="col-auto my-1">
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                        </div>
                        <div class="col-auto my-1 ml-auto">
                            <button type="submit" form="delete-group-{{ $group->id }}" class="btn btn-sm btn-outline-danger">
                                Delete group
                            </button>
                        </div>
                    </form>
                    <form id="delete-group-{{ $group->id }}" action="{{ route('sponsors.groups.destroy', $group) }}"
                        method="post" onsubmit="return confirm('Delete the group &quot;{{ addslashes($group->title) }}&quot; and all {{ $group->sponsors_count }} of its logos in every year?');">
                        @csrf
                        @method('delete')
                    </form>
                </div>

                <div class="card-body">
                    <div class="logo-list" data-group-id="{{ $group->id }}">
                        @foreach ($group->sponsors as $sponsor)
                            <div class="logo-tile {{ $sponsor->is_active ? '' : 'is-hidden' }}" draggable="{{ $q ? 'false' : 'true' }}"
                                data-id="{{ $sponsor->id }}">
                                <input type="checkbox" class="bulk-check logo-check" form="bulkSponsors" name="ids[]" value="{{ $sponsor->id }}"
                                    aria-label="Select {{ $sponsor->name ?: 'logo' }}">
                                <div class="logo-card" title="Click to edit">
                                    <img src="{{ \App\Support\Uploads::url($sponsor->logo) }}" alt="{{ $sponsor->name }}"
                                        style="--zoom: {{ ($sponsor->logo_scale ?: 100) / 100 }}" draggable="false">
                                </div>
                                <div class="logo-name" title="{{ $sponsor->name }}">
                                    {{ $sponsor->name ?: 'Untitled' }}
                                    @unless ($sponsor->is_active)
                                        <span class="badge badge-secondary">hidden</span>
                                    @endunless
                                </div>
                                <div class="logo-actions">
                                    <button type="button" class="btn btn-xs btn-outline-primary edit-logo"
                                        data-action="{{ route('sponsors.logos.update', $sponsor) }}"
                                        data-name="{{ $sponsor->name }}" data-url="{{ $sponsor->url }}"
                                        data-group="{{ $sponsor->sponsor_group_id }}"
                                        data-edition="{{ $sponsor->edition_id }}"
                                        data-active="{{ $sponsor->is_active ? 1 : 0 }}"
                                        data-scale="{{ $sponsor->logo_scale ?: 100 }}"
                                        data-logo="{{ \App\Support\Uploads::url($sponsor->logo) }}">Edit</button>
                                    <form action="{{ route('sponsors.logos.destroy', $sponsor) }}" method="post"
                                        class="d-inline" onsubmit="return confirm('Delete this logo?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-xs btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                        <div class="logo-empty text-muted small">No logos yet – add one below or drag one here.</div>
                    </div>
                </div>

                <div class="card-footer">
                    <form action="{{ route('sponsors.logos.store') }}" method="post" enctype="multipart/form-data"
                        class="form-row align-items-end">
                        @csrf
                        <input type="hidden" name="sponsor_group_id" value="{{ $group->id }}">
                        <input type="hidden" name="edition_id" value="{{ $showUntagged ? $years->first()?->id : $year?->id }}">
                        <div class="col-md-3 my-1">
                            <label class="small mb-0">Logo image</label>
                            <input type="file" name="logo" class="form-control-file" accept=".jpg,.jpeg,.png,.webp,.gif" required>
                        </div>
                        <div class="col-md-3 my-1">
                            <label class="small mb-0">Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" maxlength="150"
                                placeholder="e.g. LexisNexis">
                        </div>
                        <div class="col-md-4 my-1">
                            <label class="small mb-0">Website (optional)</label>
                            <input type="url" name="url" class="form-control form-control-sm" maxlength="500"
                                placeholder="https://...">
                        </div>
                        <div class="col-md-2 my-1">
                            <button type="submit" class="btn btn-sm btn-success btn-block" @disabled($years->isEmpty())>
                                + Add to {{ $showUntagged ? $years->first()?->year : $year?->year }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-muted">No groups yet.</p>
        @endforelse
    </div>

    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title">Add a group</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('sponsors.groups.store') }}" method="post" class="form-row align-items-end">
                @csrf
                <div class="col-md-4 my-1">
                    <label class="small mb-0">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Gold Partners" required maxlength="100">
                </div>
                <div class="col-md-3 my-1">
                    <label class="small mb-0">Anchor (optional)</label>
                    <input type="text" name="slug" class="form-control" placeholder="e.g. exhibitors" maxlength="100">
                </div>
                <div class="col-md-3 my-1">
                    <label class="small mb-0">Layout</label>
                    <select name="logo_size" class="form-control">
                        @foreach (\App\Models\SponsorGroup::SIZES as $size => $info)
                            @continue(!empty($info['hidden']))
                            <option value="{{ $size }}" @selected($size === 'small')>{{ $info['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="is_active" value="1">
                <div class="col-md-2 my-1">
                    <button type="submit" class="btn btn-success btn-block">Add group</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit logo --}}
    <div class="modal fade" id="logoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" method="post" enctype="multipart/form-data" id="logoForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Edit logo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="logo-stage">
                        <div class="small text-muted mb-2">Preview – actual size on the website</div>
                        <div class="logo-card logo-card--live"><img id="logoPreview" src="" alt=""></div>
                        <div class="small mt-2" id="logoInfo">&nbsp;</div>
                    </div>

                    <div class="form-group mt-3">
                        <label for="logoZoom" class="d-flex justify-content-between mb-1">
                            <span>Zoom</span>
                            <span><span id="logoZoomText">100</span>%
                                <button type="button" class="btn btn-link btn-sm p-0 ml-2" id="logoZoomReset">Reset</button></span>
                        </label>
                        <input type="range" class="custom-range" id="logoZoom" min="50" max="250" step="5" value="100">
                        <input type="hidden" name="logo_scale" id="logoScale" value="100">
                        <small class="form-text text-muted">Make a logo that looks small (or one that touches the edges) fit the card like the others.</small>
                    </div>

                    <div class="form-group">
                        <label class="d-block">Image</label>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px">
                            <label class="btn btn-sm btn-outline-primary mb-0">
                                <i class="fas fa-upload"></i> Replace image…
                                <input type="file" name="logo" id="logoFile" class="d-none" accept=".jpg,.jpeg,.png,.webp,.gif">
                            </label>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="logoTrim"
                                title="Cut away blank space around the logo so it fills the card">
                                <i class="fas fa-crop-alt"></i> Trim empty edges</button>
                            <button type="button" class="btn btn-sm btn-link d-none" id="logoUndo">Undo image change</button>
                        </div>
                        <small class="form-text text-muted" id="logoFileNote">Best: PNG or WebP with a transparent background, at least 640 px wide.</small>
                    </div>

                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" id="logoName" class="form-control" maxlength="150">
                    </div>
                    <div class="form-group">
                        <label>Website</label>
                        <input type="url" name="url" id="logoUrl" class="form-control" maxlength="500" placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label>Year</label>
                        <select name="edition_id" id="logoEdition" class="form-control" required>
                            @foreach ($years as $y)
                                <option value="{{ $y->id }}">{{ $y->year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Group</label>
                        <select name="sponsor_group_id" id="logoGroup" class="form-control">
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="logoActive" name="is_active" value="1">
                        <label class="custom-control-label" for="logoActive">Show on the website</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')
    <style>
        .drag-handle { cursor: grab; color: #6c757d; padding: 0 .35rem; font-size: 1.1rem; }
        .sponsor-group.dragging { opacity: .5; }
        .logo-list { display: flex; flex-wrap: wrap; gap: 12px; min-height: 70px; padding: 6px; border: 2px dashed transparent; border-radius: 6px; }
        .logo-list.drop-target { border-color: #007bff; background: #f1f7ff; }
        .logo-tile { position: relative; width: 214px; border: 1px solid #dee2e6; border-radius: 6px; background: #fff; padding: 8px; cursor: grab; }
        .logo-tile .logo-check { position: absolute; top: 6px; left: 6px; z-index: 2; width: 16px; height: 16px; }
        .logo-tile:has(.logo-check:checked) { border-color: #007bff; box-shadow: 0 0 0 2px rgba(0,123,255,.25); }
        #groupList.no-drag .logo-tile { cursor: default; }
        .logo-tile.dragging { opacity: .4; }
        .logo-tile.is-hidden { opacity: .55; }
        /* same proportions as the website card (320 x 150, padding 22 x 30) */
        .logo-card { display: flex; align-items: center; justify-content: center; width: 100%; aspect-ratio: 320 / 150;
            padding: 6.9% 9.4%; overflow: hidden; background: #fff; border: 1px solid #e6e6ef; border-radius: 8px; cursor: pointer; }
        .logo-card img { max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; transform: scale(var(--zoom, 1)); }
        .logo-card--live { width: 320px; max-width: 100%; padding: 22px 30px; border-radius: 12px; margin: 0 auto; cursor: default;
            box-shadow: 0 1px 2px rgba(20, 20, 43, .04); }
        .logo-stage { background: #f7f7fb; border-radius: 8px; padding: 16px; text-align: center; }
        .logo-name { font-size: 12px; margin: 6px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .logo-actions { display: flex; gap: 4px; }
        .logo-list .logo-empty { display: none; align-self: center; }
        .logo-list:not(:has(.logo-tile)) .logo-empty { display: block; }
    </style>
@stop

@section('js')
    @include('backend.partials.bulk-bar-js')
    <script>
        (function() {
            var status = document.getElementById('orderStatus');
            var groupList = document.getElementById('groupList');
            var dragged = null;
            var draggedGroup = null;

            function saveOrder() {
                var payload = { groups: [], sponsors: {} };
                groupList.querySelectorAll('.sponsor-group').forEach(function(g) {
                    payload.groups.push(parseInt(g.dataset.groupId, 10));
                });
                groupList.querySelectorAll('.logo-list').forEach(function(list) {
                    payload.sponsors[list.dataset.groupId] = Array.prototype.map.call(
                        list.querySelectorAll('.logo-tile'), function(t) { return parseInt(t.dataset.id, 10); });
                });
                status.textContent = 'Saving order…';
                status.className = 'small mb-3 text-muted';
                fetch(@json(route('sponsors.reorder')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                }).then(function(r) {
                    if (!r.ok) { throw new Error(r.status); }
                    status.textContent = 'Order saved.';
                    status.className = 'small mb-3 text-success';
                }).catch(function() {
                    status.textContent = 'Could not save the new order. Reload the page and try again.';
                    status.className = 'small mb-3 text-danger';
                });
            }

            function afterElement(container, selector, x, y) {
                var items = Array.prototype.filter.call(container.querySelectorAll(selector), function(el) {
                    return !el.classList.contains('dragging');
                });
                for (var i = 0; i < items.length; i++) {
                    var box = items[i].getBoundingClientRect();
                    var sameRow = y >= box.top && y <= box.bottom;
                    if ((sameRow && x < box.left + box.width / 2) || y < box.top) { return items[i]; }
                }
                return null;
            }

            // logos
            document.querySelectorAll('.logo-tile').forEach(function(tile) {
                tile.addEventListener('dragstart', function(e) {
                    dragged = tile;
                    tile.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', 'logo');
                    e.stopPropagation();
                });
                tile.addEventListener('dragend', function() {
                    tile.classList.remove('dragging');
                    document.querySelectorAll('.drop-target').forEach(function(l) { l.classList.remove('drop-target'); });
                    if (dragged) { dragged = null; saveOrder(); }
                });
            });
            document.querySelectorAll('.logo-list').forEach(function(list) {
                list.addEventListener('dragover', function(e) {
                    if (!dragged) { return; }
                    e.preventDefault();
                    list.classList.add('drop-target');
                    var after = afterElement(list, '.logo-tile', e.clientX, e.clientY);
                    var empty = list.querySelector('.logo-empty');
                    list.insertBefore(dragged, after || empty);
                });
                list.addEventListener('dragleave', function() { list.classList.remove('drop-target'); });
                list.addEventListener('drop', function(e) { e.preventDefault(); });
            });

            // groups
            document.querySelectorAll('.group-handle').forEach(function(handle) {
                var card = handle.closest('.sponsor-group');
                handle.addEventListener('dragstart', function(e) {
                    draggedGroup = card;
                    card.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', 'group');
                    e.dataTransfer.setDragImage(card, 20, 20);
                });
                handle.addEventListener('dragend', function() {
                    card.classList.remove('dragging');
                    if (draggedGroup) { draggedGroup = null; saveOrder(); }
                });
            });
            groupList.addEventListener('dragover', function(e) {
                if (!draggedGroup) { return; }
                e.preventDefault();
                var cards = Array.prototype.filter.call(groupList.querySelectorAll('.sponsor-group'), function(c) { return c !== draggedGroup; });
                var before = null;
                for (var i = 0; i < cards.length; i++) {
                    var box = cards[i].getBoundingClientRect();
                    if (e.clientY < box.top + box.height / 2) { before = cards[i]; break; }
                }
                groupList.insertBefore(draggedGroup, before);
            });

            // edit modal: live preview, zoom, trim, replace
            var form = document.getElementById('logoForm');
            var preview = document.getElementById('logoPreview');
            var zoom = document.getElementById('logoZoom');
            var zoomText = document.getElementById('logoZoomText');
            var scale = document.getElementById('logoScale');
            var fileInput = document.getElementById('logoFile');
            var info = document.getElementById('logoInfo');
            var undo = document.getElementById('logoUndo');
            var trimBtn = document.getElementById('logoTrim');
            var originalSrc = '';
            var objectUrl = null;
            var note = '';

            function setZoom(value) {
                value = Math.max(50, Math.min(250, parseInt(value, 10) || 100));
                zoom.value = value;
                scale.value = value;
                zoomText.textContent = value;
                preview.style.setProperty('--zoom', value / 100);
            }
            zoom.addEventListener('input', function() { setZoom(zoom.value); });
            document.getElementById('logoZoomReset').addEventListener('click', function() { setZoom(100); });

            function showInfo() {
                if (!preview.naturalWidth) { info.innerHTML = '&nbsp;'; return; }
                var w = preview.naturalWidth, h = preview.naturalHeight;
                var low = w < 400 && h < 190;
                info.className = 'small mt-2 ' + (low ? 'text-danger' : (note ? 'text-success' : 'text-muted'));
                info.className = info.className.replace('text-muted', objectUrl && !note ? 'text-primary' : 'text-muted');
                info.textContent = (note || (objectUrl ? 'New image ' : 'Image ') + w + ' × ' + h + ' px' + (objectUrl ? ' – click Save to keep it.' : ''))
                    + (low ? ' – low resolution, may look blurry. Upload a larger image if you can.' : '');
            }
            preview.addEventListener('load', showInfo);

            function setFile(file, message) {
                note = message || '';
                if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
                if (file) {
                    var dt = new DataTransfer();
                    dt.items.add(file);
                    fileInput.files = dt.files;
                    objectUrl = URL.createObjectURL(file);
                    preview.src = objectUrl;
                    undo.classList.remove('d-none');
                } else {
                    fileInput.value = '';
                    preview.src = originalSrc;
                    undo.classList.add('d-none');
                }
            }
            fileInput.addEventListener('change', function() {
                var file = fileInput.files[0];
                if (!file) { return; }
                if (file.size > 2 * 1024 * 1024) { alert('That image is larger than 2 MB. Please use a smaller file.'); setFile(null); return; }
                setFile(file);
            });
            undo.addEventListener('click', function() { setFile(null); });

            // cut away the blank border (transparent, or the colour of the corners)
            trimBtn.addEventListener('click', function() {
                var img = new Image();
                img.onload = function() {
                    var c = document.createElement('canvas');
                    c.width = img.naturalWidth; c.height = img.naturalHeight;
                    var ctx = c.getContext('2d');
                    ctx.drawImage(img, 0, 0);
                    var data;
                    try { data = ctx.getImageData(0, 0, c.width, c.height).data; }
                    catch (e) { alert('This image cannot be trimmed here. Trim it in an image editor and use Replace image.'); return; }
                    var W = c.width, H = c.height, bg = [data[0], data[1], data[2], data[3]];
                    function blank(i) {
                        if (data[i + 3] < 16) { return true; }
                        if (bg[3] < 16) { return false; }
                        return Math.abs(data[i] - bg[0]) < 24 && Math.abs(data[i + 1] - bg[1]) < 24 && Math.abs(data[i + 2] - bg[2]) < 24;
                    }
                    var top = H, left = W, right = -1, bottom = -1;
                    for (var y = 0; y < H; y++) {
                        for (var x = 0; x < W; x++) {
                            if (!blank((y * W + x) * 4)) {
                                if (x < left) { left = x; } if (x > right) { right = x; }
                                if (y < top) { top = y; } bottom = y;
                            }
                        }
                    }
                    if (right < 0) { alert('The image looks empty – nothing to trim.'); return; }
                    var pad = Math.round(Math.max(right - left, bottom - top) * 0.02);
                    left = Math.max(0, left - pad); top = Math.max(0, top - pad);
                    right = Math.min(W - 1, right + pad); bottom = Math.min(H - 1, bottom + pad);
                    var w = right - left + 1, h = bottom - top + 1;
                    if (w >= W - 2 && h >= H - 2) { alert('There is no empty border to trim on this logo.'); return; }
                    var out = document.createElement('canvas');
                    out.width = w; out.height = h;
                    out.getContext('2d').drawImage(c, left, top, w, h, 0, 0, w, h);
                    var save = function(blob, ext) {
                        if (blob.size > 2 * 1024 * 1024 && ext === 'png') {
                            out.toBlob(function(b) { save(b, 'webp'); }, 'image/webp', 0.92);
                            return;
                        }
                        setFile(new File([blob], 'logo-trimmed.' + ext, { type: blob.type }),
                            'Trimmed from ' + W + ' × ' + H + ' to ' + w + ' × ' + h + ' px – click Save to keep it.');
                        setZoom(100);
                    };
                    out.toBlob(function(b) { save(b, 'png'); }, 'image/png');
                };
                img.onerror = function() { alert('Could not load the image to trim it.'); };
                img.src = preview.src;
            });

            function openEditor(btn) {
                form.action = btn.dataset.action;
                originalSrc = btn.dataset.logo;
                setFile(null);
                document.getElementById('logoName').value = btn.dataset.name || '';
                document.getElementById('logoUrl').value = btn.dataset.url || '';
                document.getElementById('logoGroup').value = btn.dataset.group;
                document.getElementById('logoEdition').value = btn.dataset.edition || '{{ $year?->id }}';
                document.getElementById('logoActive').checked = btn.dataset.active === '1';
                setZoom(btn.dataset.scale || 100);
                $('#logoModal').modal('show');
            }
            document.querySelectorAll('.edit-logo').forEach(function(btn) {
                btn.addEventListener('click', function() { openEditor(btn); });
            });
            document.querySelectorAll('.logo-tile .logo-card').forEach(function(card) {
                card.addEventListener('click', function() { openEditor(card.closest('.logo-tile').querySelector('.edit-logo')); });
            });
        })();
    </script>
@stop
