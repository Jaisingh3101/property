@extends('layouts.admin')

@section('page-title')
{{ __('Create Bank Format') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('auction.dashboard') }}">Auction Audit</a></li>
    <li class="breadcrumb-item"><a href="{{ route('auction.forms.index') }}">Form Formats</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">

        {{-- Tab switcher --}}
        <div class="d-flex gap-2 mb-4">
            <button onclick="switchTab('import')" id="tab-import"
                class="btn btn-primary btn-sm px-4">&#128161; Smart HTML Import</button>
            <button onclick="switchTab('manual')" id="tab-manual"
                class="btn btn-light btn-sm px-4">&#9998; Manual Builder</button>
        </div>

        {{-- Smart HTML Import --}}
        <div id="pane-import">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">&#128161; Smart HTML Import &rarr; Visual Mapper</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('auction.forms.process_html') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Target Bank</label>
                                <select name="bank_id" required class="form-control">
                                    @foreach($banks as $bank)
                                        <option value="{{ $bank->id }}">{{ $bank->name }} ({{ $bank->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Property Category</label>
                                <select name="property_type_id" required class="form-control">
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Paste Bank Format HTML</label>
                            <small class="text-muted d-block mb-1">Paste the complete HTML received from the bank (PDF-converted format)</small>
                            <textarea name="html_content" required rows="14"
                                placeholder="Paste the complete HTML here..."
                                class="form-control font-monospace" style="font-size:12px;"></textarea>
                        </div>

                        <div class="alert alert-info p-3">
                            <strong>How it works:</strong>
                            <ul class="mb-0 mt-1 small">
                                <li>Paste the bank HTML &rarr; It will render exactly as provided on the next screen</li>
                                <li>Click on any text element &rarr; A mapping sidebar will open</li>
                                <li>Choose: <strong>Agent fills</strong> or <strong>Fixed default value</strong></li>
                                <li>Save &rarr; Agent survey form &amp; report template are both ready!</li>
                            </ul>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-5">
                                Open Visual Mapper &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Manual Builder --}}
        <div id="pane-manual" class="d-none">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Manual Field Builder</h5></div>
                <div class="card-body">
                    <p class="text-muted small">Manual builder coming soon. Use Smart HTML Import for best results.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function switchTab(tab) {
    document.getElementById('pane-import').classList.toggle('d-none', tab !== 'import');
    document.getElementById('pane-manual').classList.toggle('d-none', tab !== 'manual');
    document.getElementById('tab-import').className = tab === 'import'
        ? 'btn btn-primary btn-sm px-4' : 'btn btn-light btn-sm px-4';
    document.getElementById('tab-manual').className = tab === 'manual'
        ? 'btn btn-primary btn-sm px-4' : 'btn btn-light btn-sm px-4';
}
</script>
@endsection
