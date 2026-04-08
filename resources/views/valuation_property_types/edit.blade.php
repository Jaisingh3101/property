@extends('layouts.admin')
@section('page-title')
    {{ __('Edit Property Type') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('valuation-property-types.index') }}">{{ __('Property Types') }}</a></li>
    <li class="breadcrumb-item">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-6 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{ route('valuation-property-types.update', $type->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __('Type Name') }}</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $type->name }}" required>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">{{ __('Update Type') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
