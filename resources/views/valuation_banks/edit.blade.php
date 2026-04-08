@extends('layouts.admin')
@section('page-title')
    {{ __('Edit Valuation Bank') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('valuation-banks.index') }}">{{ __('Valuation Banks') }}</a></li>
    <li class="breadcrumb-item">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-6 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{ route('valuation-banks.update', $bank->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __('Bank Name') }}</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $bank->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="code" class="form-label">{{ __('Bank Code') }}</label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ $bank->code }}" required>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">{{ __('Update Bank') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
