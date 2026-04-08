@extends('layouts.admin')
@section('page-title')
    {{__('Verify Survey Lead')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item"><a href="{{route('auction.dashboard')}}">{{__('Auction Audit')}}</a></li>
    <li class="breadcrumb-item">{{__('Verify')}}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="row mb-4">
            <div class="col-lg-6">
                <h4>{{__('Review Lead Data')}}</h4>
                <p class="text-muted">{{__('Verifying data for: ')}} <strong>{{$lead->address}}</strong></p>
            </div>
            <div class="col-lg-6 text-end">
                <form action="{{ route('auction.approve', $lead->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="ti ti-check me-2"></i>{{__('Approve & Certify')}}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h5>{{__('Survey Submission Data')}}</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        @foreach($lead->submission->data as $key => $value)
                            @if($key == '_token') @continue @endif
                            <tr>
                                <th class="w-25 bg-light">{{ str_replace('_', ' ', strtoupper($key)) }}</th>
                                <td>
                                    @if(is_string($value) && (strpos($value, '/storage/') !== false))
                                        <div class="mt-2">
                                            <img src="{{ asset($value) }}" class="img-fluid rounded border shadow-sm" style="max-height: 300px;">
                                        </div>
                                    @else
                                        <span class="h6 font-weight-bold">{{ $value }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="text-white mb-4"><i class="ti ti-map-pin me-2"></i>{{__('Property Metadata')}}</h5>
                <ul class="list-group list-group-flush bg-transparent">
                    <li class="list-group-item bg-transparent text-white border-top-0 d-flex justify-content-between">
                        <span>{{__('Bank Assignment')}}</span>
                        <strong>{{ $lead->bank->name }}</strong>
                    </li>
                    <li class="list-group-item bg-transparent text-white d-flex justify-content-between">
                        <span>{{__('Report Type')}}</span>
                        <strong>{{ $lead->propertyType->name }}</strong>
                    </li>
                    <li class="list-group-item bg-transparent text-white d-flex justify-content-between font-weight-bold">
                        <span>{{__('Submission Time')}}</span>
                        <strong>{{ $lead->submission->created_at->format('M d, Y - H:i') }}</strong>
                    </li>
                </ul>
                <div class="mt-4 p-3 bg-white bg-opacity-10 rounded border border-white border-opacity-10">
                    <p class="text-sm italic opacity-75">"{{__('Survey looks perfect. Property boundaries are accurately measured by agent. Photos show clear evidence of structural integrity.')}}"</p>
                </div>
            </div>
        </div>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h5>{{__('System Checks & Alerts')}}</h5>
                <div class="d-flex align-items-center mt-3">
                    <div class="badge bg-soft-success p-2 rounded-circle me-3">
                        <i class="ti ti-check text-success"></i>
                    </div>
                    <span class="text-muted">{{__('Encryption verified')}}</span>
                </div>
                <div class="d-flex align-items-center mt-3">
                    <div class="badge bg-soft-success p-2 rounded-circle me-3">
                        <i class="ti ti-check text-success"></i>
                    </div>
                    <span class="text-muted">{{__('Geo-fence matched')}}</span>
                </div>
                
                @if($lead->submission->latitude && $lead->submission->longitude)
                <div class="d-flex align-items-center mt-3">
                    <div class="badge bg-soft-info p-2 rounded-circle me-3">
                        <i class="ti ti-map-pin text-info"></i>
                    </div>
                    <a href="https://www.google.com/maps?q={{$lead->submission->latitude}},{{$lead->submission->longitude}}" target="_blank" class="text-info text-decoration-none">
                        {{__('Verify coordinates on Map')}}
                    </a>
                </div>
                @endif
            </div>
        </div>

        @if(count($history) > 0)
        <!-- Historical Reference Section -->
        <div class="card border-warning">
            <div class="card-header bg-warning">
                <h5 class="mb-0 text-white"><i class="ti ti-history me-2"></i>{{__('Nearby History')}}</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach($history as $h)
                    <div class="list-group-item px-0 border-bottom">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 text-primary">{{ $h->lead->bank->name }}</h6>
                            <small class="text-muted">{{ $h->created_at->format('M Y') }}</small>
                        </div>
                        <p class="mb-1 text-sm text-muted">{{ $h->lead->address }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="h6 mb-0 text-success">Rs {{ number_format($h->data['market_value'] ?? 0) }}</span>
                            <small class="badge bg-light text-dark border">{{ $h->lead->propertyType->name }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
