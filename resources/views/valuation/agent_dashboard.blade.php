@extends('layouts.admin')
@section('page-title')
    {{__('Field Agent Portal')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Auction Audit Assignments')}}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="row mb-4">
            <div class="col-lg-12">
                <h4>{{__('Active Field Assignments')}}</h4>
                <p class="text-muted">{{__('Capture field data accurately for bank reports')}}</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse($leads as $lead)
    <div class="col-xxl-3 col-lg-4 col-sm-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex flex-column h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-primary px-3 py-2 rounded-3 text-xs uppercase">{{__('New Assignment')}}</span>
                    <small class="text-muted font-monospace">#{{ $lead->id }}</small>
                </div>
                
                <h5 class="card-title font-weight-bold mb-2">{{ $lead->address }}</h5>
                <p class="text-muted text-sm mb-4">
                    <i class="ti ti-map-pin me-1 text-primary"></i> {{__('Location Geofenced')}}
                </p>

                <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-xs text-muted font-weight-bold text-uppercase d-block mb-1">{{__('Target Bank')}}</small>
                        <span class="font-weight-bold text-sm"><i class="ti ti-building-bank me-1"></i> {{ $lead->bank->name }}</span>
                    </div>
                    <a href="{{ route('auction.survey', $lead->id) }}" class="btn btn-sm btn-primary px-3 py-2 rounded-2">
                        {{__('Start Survey')}}
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card shadow-sm border-dashed text-center py-5">
            <div class="card-body">
                <div class="theme-avtar bg-light mx-auto mb-4">
                    <i class="ti ti-folder text-muted"></i>
                </div>
                <h5>{{__('No active leads assigned')}}</h5>
                <p class="text-muted text-sm mx-auto" style="max-width: 300px;">{{__('Please wait for the admin to assign new property survey tasks.')}}</p>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection
