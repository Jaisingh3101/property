@extends('layouts.admin')

@section('page-title')
{{ __('Bank Format Designer') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('auction.dashboard') }}">{{ __('Auction Audit') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Form Formats') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Bank Survey Formats</h5>
                <a href="{{ route('auction.forms.create') }}" class="btn btn-primary btn-sm">
                    + Create New Format
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Bank</th>
                                <th>Property Type</th>
                                <th>Fields Count</th>
                                <th>Blade Template</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($forms as $form)
                            @php
                                $fc = 0;
                                foreach($form->fields ?? [] as $f) {
                                    if(($f['type'] ?? '') !== 'section_header') $fc++;
                                }
                                $bankCode = strtolower($form->bank->code ?? '');
                                $typeSlug = strtolower(str_replace(' ', '_', $form->propertyType->name ?? ''));
                                $templatePath = "valuation/reports/{$bankCode}/{$typeSlug}.blade.php";
                                $templateExists = file_exists(resource_path("views/{$templatePath}"));
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ $form->bank->name ?? '-' }}
                                    <small class="text-muted">({{ $form->bank->code ?? '' }})</small>
                                </td>
                                <td>{{ $form->propertyType->name ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-primary">{{ $fc }} agent fields</span>
                                </td>
                                <td>
                                    @if($templateExists)
                                        <span class="badge badge-success">✓ Ready</span>
                                        <small class="text-muted d-block">{{ $templatePath }}</small>
                                    @else
                                        <span class="badge badge-warning">⚠ Not generated</span>
                                    @endif
                                </td>
                                <td>{{ $form->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No formats configured yet.
                                    <a href="{{ route('auction.forms.create') }}">Create one now →</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
