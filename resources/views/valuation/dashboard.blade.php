@extends('layouts.admin')
@section('page-title')
    {{__('Auction Audit Dashboard')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Auction Audit')}}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-xxl-3 col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="theme-avtar bg-primary">
                    <i class="ti ti-list"></i>
                </div>
                <p class="text-muted text-sm mt-4 mb-2">{{__('Total Leads')}}</p>
                <h6 class="mb-3">{{$stats['total_leads']}}</h6>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="theme-avtar bg-warning">
                    <i class="ti ti-clock"></i>
                </div>
                <p class="text-muted text-sm mt-4 mb-2">{{__('Pending Surveys')}}</p>
                <h6 class="mb-3">{{$stats['pending']}}</h6>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="theme-avtar bg-success">
                    <i class="ti ti-camera"></i>
                </div>
                <p class="text-muted text-sm mt-4 mb-2">{{__('Surveyed')}}</p>
                <h6 class="mb-3">{{$stats['surveyed']}}</h6>
            </div>
        </div>
    </div>
    <div class="col-xxl-3 col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="theme-avtar bg-info">
                    <i class="ti ti-chart-bar"></i>
                </div>
                <p class="text-muted text-sm mt-4 mb-2">{{__('Verified')}}</p>
                <h6 class="mb-3">{{$stats['verified']}}</h6>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>{{__('Assign New Property Survey')}}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('auction.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label class="form-label">{{__('Select Bank')}}</label>
                            <select name="bank_id" required class="form-control">
                                @foreach($banks as $b) <option value="{{ $b->id }}">{{ $b->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="form-label">{{__('Property Category')}}</label>
                            <select name="property_type_id" required class="form-control">
                                @foreach($pTypes as $pt) <option value="{{ $pt->id }}">{{ $pt->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="form-label">{{__('Assign Field Agent')}}</label>
                            <select name="agent_name" required class="form-control">
                                @foreach($employees as $e) <option value="{{ $e->name }}">{{ $e->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="form-label">{{__('Property Address')}}</label>
                            <input type="text" name="address" required placeholder="Ex: Flat 402, Block B, Gurgaon..." class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">{{__('Latitude')}}</label>
                                    <input type="text" name="latitude" placeholder="Optional for Dispatch" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{__('Longitude')}}</label>
                                    <input type="text" name="longitude" placeholder="Optional for Dispatch" class="form-control">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">{{__('Dispatch Survey Task')}}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header card-body table-border-style">
                <h5>{{__('Lead Registry')}}</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="pc-dt-simple">
                        <thead>
                            <tr>
                                <th>{{__('ID')}}</th>
                                <th>{{__('Address')}}</th>
                                <th>{{__('SLA')}}</th>
                                <th>{{__('Bank & Type')}}</th>
                                <th>{{__('Agent')}}</th>
                                <th>{{__('Status')}}</th>
                                <th class="text-end">{{__('Action')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                            <tr>
                                <td>#{{ $lead->id }}</td>
                                <td>
                                    {{ $lead->address }}
                                    @if($lead->has_history)
                                        <div class="mt-1">
                                            <span class="badge bg-danger p-1 px-2 rounded" title="Nearby historical valuations found!">
                                                <i class="ti ti-alert-triangle"></i> History Alert
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->is_delayed)
                                        <span class="badge bg-danger p-2 px-3 rounded" data-bs-toggle="tooltip" title="Exceeded SLA Days">
                                            <i class="ti ti-clock-stop"></i> SLA BREACH
                                        </span>
                                    @else
                                        <span class="badge bg-success p-2 px-3 rounded">
                                            <i class="ti ti-circle-check"></i> ON TIME
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-primary p-2 px-3 rounded">{{$lead->bank->name}}</span><br>
                                    <small class="text-muted">{{$lead->propertyType->name}}</small>
                                </td>
                                <td>{{ $lead->agent_name }}</td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'PENDING'  => 'bg-warning',
                                            'SURVEYED' => 'bg-info',
                                            'VERIFIED' => 'bg-success',
                                        ];
                                    @endphp
                                    <span class="badge {{$statusClass[$lead->status] ?? 'bg-secondary'}} p-2 px-3 rounded">{{$lead->status}}</span>
                                </td>
                                <td class="text-end">
                                    @if($lead->status == 'SURVEYED')
                                        <div class="action-btn bg-info ms-2">
                                            <a href="{{ route('auction.verify', $lead->id) }}" class="mx-3 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" title="{{__('Review Survey')}}">
                                                <i class="ti ti-eye text-white"></i>
                                            </a>
                                        </div>
                                    @elseif($lead->status == 'VERIFIED')
                                        <div class="action-btn bg-success ms-2">
                                            <a href="{{ route('auction.report', $lead->id) }}" target="_blank" class="mx-3 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" title="{{__('Generate Report')}}">
                                                <i class="ti ti-file-text text-white"></i>
                                            </a>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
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
