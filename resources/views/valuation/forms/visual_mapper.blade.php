<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Format Mapper — {{ $bank->name }} / {{ $type->name }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f1f5f9; font-family: 'Inter', sans-serif; margin: 0; }

        .mappable { cursor: pointer; transition: background 0.15s; border-radius: 3px; }
        .mappable:hover { background: rgba(59,130,246,0.18) !important; outline: 2px dashed #3b82f6 !important; }
        .mapped-agent   { background: rgba(34,197,94,0.22)  !important; outline: 2px solid #22c55e !important; border-radius:3px; }
        .mapped-default { background: rgba(234,179,8,0.22)  !important; outline: 2px solid #eab308 !important; border-radius:3px; }

        #topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 12px 24px;
                   display:flex; align-items:center; justify-content:space-between;
                   position:sticky; top:0; z-index:100; box-shadow: 0 1px 4px rgba(0,0,0,.06); }

        #sidebar { position: fixed; right: 0; top: 65px; height: calc(100vh - 65px);
                   width: 380px; background: #fff; border-left: 1px solid #e2e8f0;
                   box-shadow: -4px 0 20px rgba(0,0,0,.08); z-index: 200;
                   display: flex; flex-direction: column;
                   transform: translateX(110%); transition: transform 0.3s ease; }
        #sidebar.open { transform: translateX(0); }

        #workspace { margin-right: 0; transition: margin-right 0.3s; overflow: auto;
                      height: calc(100vh - 65px); padding: 20px; }
        #workspace.shifted { margin-right: 380px; }

        #format-preview { background: #fff; border-radius: 8px; box-shadow: 0 2px 16px rgba(0,0,0,.06);
                           padding: 20px; min-height: 400px; }
        #format-preview * { max-width: 100%; }

        #drawer { position:fixed; bottom:0; left:0; right:0; background:#fff;
                  border-top:1px solid #e2e8f0; z-index:90; transition: max-height 0.3s; max-height:52px; overflow:hidden; }

        .legend-dot { width:10px; height:10px; border-radius:50%; display:inline-block; margin-right:4px; }

        .mode-btn { border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px;
                    cursor:pointer; text-align:center; transition: all 0.2s; background:#fff; }
        .mode-btn:hover { border-color: #94a3b8; }
        .mode-btn.active-agent { border-color: #22c55e; background: #f0fdf4; }
        .mode-btn.active-default { border-color: #eab308; background: #fefce8; }
    </style>
</head>
<body>

{{-- TOP BAR --}}
<div id="topbar">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('auction.forms.create') }}" class="text-muted text-decoration-none">&larr; Back</a>
        <div>
            <div class="fw-black text-dark" style="font-size:16px;font-weight:800;">Visual Format Mapper</div>
            <div class="text-muted" style="font-size:12px;">{{ $bank->name }} &rsaquo; {{ $type->name }}</div>
        </div>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="small text-muted">
            <span class="legend-dot bg-success"></span>Agent fills &nbsp;
            <span class="legend-dot bg-warning"></span>Fixed value &nbsp;
            <span class="legend-dot" style="background:#93c5fd;"></span>Click to map
        </span>
        <span id="field-counter" class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">0 fields mapped</span>
        <button onclick="saveDesign()" id="save-btn" class="btn btn-primary px-4">Save Format</button>
    </div>
</div>

{{-- MAIN WORKSPACE --}}
<div id="workspace">
    <div id="format-preview">
        {!! $html !!}
    </div>
</div>

{{-- SIDEBAR --}}
<div id="sidebar">
    <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
        <span class="fw-bold">Map This Field</span>
        <button onclick="closeSidebar()" class="btn btn-sm btn-light">&times;</button>
    </div>
    <div class="flex-fill overflow-auto p-4 d-flex flex-column gap-3">

        <div class="bg-light border rounded-3 p-3">
            <div class="text-muted small fw-bold text-uppercase mb-1">Selected Text</div>
            <div id="selected-text-preview" class="fw-semibold text-dark small"></div>
        </div>

        <div>
            <div class="text-muted small fw-bold text-uppercase mb-2">This field is&hellip;</div>
            <div class="row g-2">
                <div class="col-6">
                    <div class="mode-btn" id="btn-agent" onclick="setMode('agent')">
                        <div style="font-size:20px">&#9998;</div>
                        <div class="fw-bold small mt-1">Agent fills</div>
                        <div class="text-muted" style="font-size:11px;">Shown in survey form</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="mode-btn" id="btn-default" onclick="setMode('default')">
                        <div style="font-size:20px">&#128204;</div>
                        <div class="fw-bold small mt-1">Fixed value</div>
                        <div class="text-muted" style="font-size:11px;">Always the same</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="agent-fields" class="d-flex flex-column gap-3">
            <div>
                <label class="form-label small fw-bold">Field Label <span class="text-danger">*</span></label>
                <input id="field-label" type="text" class="form-control form-control-sm" placeholder="e.g. Name of Applicant">
            </div>
            <div>
                <label class="form-label small fw-bold">Field Key (unique) <span class="text-danger">*</span></label>
                <input id="field-key" type="text" class="form-control form-control-sm font-monospace" placeholder="e.g. applicant_name">
            </div>
            <div>
                <label class="form-label small fw-bold">Input Type</label>
                <select id="field-type" class="form-select form-select-sm">
                    <option value="text">Short Text</option>
                    <option value="number">Number / Measurement</option>
                    <option value="textarea">Long Text / Address</option>
                    <option value="date">Date</option>
                    <option value="file">Photo Upload</option>
                </select>
            </div>
        </div>

        <div id="default-fields" class="d-none">
            <label class="form-label small fw-bold">Fixed Value</label>
            <input id="default-value" type="text" class="form-control form-control-sm" placeholder="Value that will always remain the same">
            <div class="text-muted mt-1" style="font-size:11px;">Leave as-is to keep the existing text, or edit to override it</div>
        </div>
    </div>
    <div class="p-3 border-top d-flex flex-column gap-2">
        <button onclick="applyMapping()" class="btn btn-success w-100">Apply Mapping</button>
        <button onclick="closeSidebar()" class="btn btn-light w-100">Cancel</button>
    </div>
</div>

{{-- BOTTOM DRAWER --}}
<div id="drawer" onclick="toggleDrawer()" style="cursor:pointer;">
    <div class="d-flex align-items-center justify-content-between px-4 py-2">
        <span class="fw-bold small">Mapped Fields</span>
        <span id="drawer-arrow">&#9650;</span>
    </div>
    <div id="drawer-body" class="px-4 pb-3 overflow-auto" style="max-height:220px; display:none;" onclick="event.stopPropagation()">
        <table class="table table-sm table-bordered mb-0">
            <thead><tr>
                <th style="font-size:11px;">Label</th>
                <th style="font-size:11px;">Key</th>
                <th style="font-size:11px;">Type</th>
                <th style="font-size:11px;">Action</th>
            </tr></thead>
            <tbody id="fields-table-body"></tbody>
        </table>
    </div>
</div>

@php
    /* Pass the save route to JS safely — avoids any Blade/JS conflict */
    $saveUrl = route('auction.forms.save_visual');
@endphp

<script>
var SAVE_URL = "{{ $saveUrl }}";

// State
var selectedElement = null;
var currentMode     = 'agent';
var mappedFields    = [];
var drawerOpen      = false;

// Inject click listeners into every text node
document.addEventListener('DOMContentLoaded', function() {
    makeClickable(document.getElementById('format-preview'));
});

function makeClickable(root) {
    var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
        acceptNode: function(node) {
            var t = node.textContent.trim();
            if (!t || t.length < 2) return NodeFilter.FILTER_REJECT;
            var p = node.parentElement;
            if (['SCRIPT','STYLE','META','HEAD','BUTTON'].indexOf(p.tagName) !== -1) return NodeFilter.FILTER_REJECT;
            return NodeFilter.FILTER_ACCEPT;
        }
    });
    var nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    nodes.forEach(function(textNode) {
        var span = document.createElement('span');
        span.className   = 'mappable';
        span.textContent = textNode.textContent;
        span.title       = 'Click to map this field';
        span.addEventListener('click', function(e) { e.stopPropagation(); openSidebar(span); });
        textNode.replaceWith(span);
    });
}

// Sidebar
function openSidebar(el) {
    selectedElement = el;
    document.getElementById('selected-text-preview').textContent = el.textContent.trim();
    var text = el.textContent.trim();
    document.getElementById('field-label').value   = text.replace(/[:]/g,'').trim();
    document.getElementById('field-key').value     = text.toLowerCase().replace(/[^a-z0-9\s]/g,'').trim().replace(/\s+/g,'_').substring(0,30);
    document.getElementById('default-value').value = text.trim();
    setMode('agent');
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('workspace').classList.add('shifted');
}

function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('workspace').classList.remove('shifted');
    selectedElement = null;
}

// Mode toggle
function setMode(mode) {
    currentMode = mode;
    document.getElementById('agent-fields').classList.toggle('d-none', mode !== 'agent');
    document.getElementById('default-fields').classList.toggle('d-none', mode !== 'default');
    document.getElementById('btn-agent').className   = 'mode-btn' + (mode === 'agent'   ? ' active-agent'   : '');
    document.getElementById('btn-default').className = 'mode-btn' + (mode === 'default' ? ' active-default' : '');
}

// Apply Mapping
function applyMapping() {
    if (!selectedElement) return;
    if (currentMode === 'agent') {
        var label = document.getElementById('field-label').value.trim();
        var key   = document.getElementById('field-key').value.trim();
        var type  = document.getElementById('field-type').value;
        if (!label || !key) { alert('Label and Key are both required!'); return; }

        // Build Blade placeholder WITHOUT triggering Blade parser
        // Split {{ so Blade never sees it as a directive
        var placeholder = '{' + '{ $data[\'' + key + '\'] ?? \'\' }' + '}';
        selectedElement.textContent   = placeholder;
        selectedElement.dataset.field = key;
        selectedElement.classList.add('mapped-agent');
        selectedElement.classList.remove('mappable');
        selectedElement.title = 'Agent fills: ' + label;
        mappedFields.push({ label: label, key: key, type: type, mode: 'agent', defaultValue: '' });
    } else {
        var val = document.getElementById('default-value').value.trim();
        selectedElement.textContent   = val;
        selectedElement.dataset.field = '__default__';
        selectedElement.classList.add('mapped-default');
        selectedElement.classList.remove('mappable');
        selectedElement.title = 'Fixed: ' + val;
    }
    updateCounter(); refreshTable(); closeSidebar();
}

// Counter & Table
function updateCounter() {
    var n = 0;
    mappedFields.forEach(function(f) { if (f.mode === 'agent') n++; });
    document.getElementById('field-counter').textContent = n + ' field' + (n !== 1 ? 's' : '') + ' mapped';
}

function refreshTable() {
    var tbody = document.getElementById('fields-table-body');
    tbody.innerHTML = '';
    mappedFields.forEach(function(f, i) {
        if (f.mode !== 'agent') return;
        tbody.innerHTML +=
            '<tr>'
            + '<td style="font-size:12px">' + f.label + '</td>'
            + '<td class="font-monospace text-primary" style="font-size:11px">' + f.key + '</td>'
            + '<td style="font-size:12px">' + f.type + '</td>'
            + '<td><button onclick="removeField(' + i + ')" class="btn btn-danger btn-sm py-0 px-2" style="font-size:11px">Remove</button></td>'
            + '</tr>';
    });
}

function removeField(i) { mappedFields.splice(i, 1); updateCounter(); refreshTable(); }

function toggleDrawer() {
    drawerOpen = !drawerOpen;
    document.getElementById('drawer').style.maxHeight = drawerOpen ? '300px' : '52px';
    document.getElementById('drawer-arrow').innerHTML = drawerOpen ? '&#9660;' : '&#9650;';
    document.getElementById('drawer-body').style.display = drawerOpen ? 'block' : 'none';
}

// SAVE DESIGN
async function saveDesign() {
    var agentFields = mappedFields.filter(function(f) { return f.mode === 'agent'; });
    if (agentFields.length === 0) {
        alert('No agent fields mapped yet! Please map at least one field before saving.');
        return;
    }
    var modifiedHtml = document.getElementById('format-preview').innerHTML;
    var btn = document.getElementById('save-btn');
    btn.textContent = 'Saving...';
    btn.disabled    = true;

    try {
        var res = await fetch(SAVE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                modified_html: modifiedHtml,
                fields_json:   JSON.stringify(agentFields.map(function(f) {
                    return { label: f.label, type: f.type, name: f.key };
                }))
            })
        });
        var data = await res.json();
        if (data.success) {
            alert('Success! ' + data.message + '\n\nAgent survey form is ready.');
            window.location.href = data.redirect;
        } else {
            alert('Error: ' + data.message);
            btn.textContent = 'Save Format';
            btn.disabled    = false;
        }
    } catch(err) {
        alert('Network error. Please try again.');
        btn.textContent = 'Save Format';
        btn.disabled    = false;
    }
}
</script>
</body>
</html>
