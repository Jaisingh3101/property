@extends('layouts.admin')
@section('page-title')
    {{ __('Create Valuation Lead') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('valuation-leads.index') }}">{{ __('Valuation Leads') }}</a></li>
    <li class="breadcrumb-item">{{ __('Create') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{ route('valuation-leads.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="bank_id" class="form-label">{{ __('Bank') }}</label>
                                <select class="form-control select2" id="bank_id" name="bank_id" required>
                                    @foreach ($banks as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="property_type_id" class="form-label">{{ __('Property Type') }}</label>
                                <select class="form-control select2" id="property_type_id" name="property_type_id" required>
                                    @foreach ($propertyTypes as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="agent_name" class="form-label">{{ __('Applicant/Agent Name') }}</label>
                                <input type="text" class="form-control" id="agent_name" name="agent_name" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="address" class="form-label">{{ __('Property Address') }}</label>
                                <input type="text" class="form-control" id="address" name="address" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="latitude" class="form-label">{{ __('Latitude') }}</label>
                                <input type="number" step="any" class="form-control" id="latitude" name="latitude">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="longitude" class="form-label">{{ __('Longitude') }}</label>
                                <input type="number" step="any" class="form-control" id="longitude" name="longitude">
                            </div>
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary">{{ __('Create Lead') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
