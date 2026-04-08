@extends('layouts.admin')
@section('page-title')
    {{ __('Create Valuation Bank') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('valuation-banks.index') }}">{{ __('Valuation Banks') }}</a></li>
    <li class="breadcrumb-item">{{ __('Create') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-6 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{ route('valuation-banks.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __('Bank Name') }}</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="code" class="form-label">{{ __('Bank Code') }}</label>
                            <input type="text" class="form-control" id="code" name="code" required>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">{{ __('Create Bank') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
