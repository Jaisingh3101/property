@extends('layouts.admin')
@section('page-title')
    {{ __('Valuation History') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('valuation-leads.index') }}">{{ __('Valuation Leads') }}</a></li>
    <li class="breadcrumb-item">{{ __('History') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5>{{ __('Historical Valuations for') }}: {{ $lead->address }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Valuation Amount') }}</th>
                                    <th>{{ __('Latitude') }}</th>
                                    <th>{{ __('Longitude') }}</th>
                                    <th>{{ __('Details') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($history as $h)
                                    <tr>
                                        <td>{{ $h->valuation_date }}</td>
                                        <td>${{ number_format($h->amount, 2) }}</td>
                                        <td>{{ $h->latitude }}</td>
                                        <td>{{ $h->longitude }}</td>
                                        <td>{!! nl2br(e($h->data)) !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
