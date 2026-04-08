@extends('layouts.admin')
@section('page-title')
    {{ __('Create Property Type') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('valuation-property-types.index') }}">{{ __('Property Types') }}</a></li>
    <li class="breadcrumb-item">{{ __('Create') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-6 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{ route('valuation-property-types.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __('Type Name') }}</label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="e.g. Residential, Commercial, Land">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">{{ __('Create Type') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
