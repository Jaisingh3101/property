@extends('layouts.admin')
@section('page-title')
    {{ __('Manage Valuation Leads') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item">{{ __('Valuation Leads') }}</li>
@endsection

@section('action-btn')
    <div class="float-end">
        <a href="{{ route('valuation-leads.export') }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="{{ __('Export') }}">
            <i class="ti ti-file-export"></i>
        </a>
        <a href="{{ route('valuation-leads.create') }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="{{ __('Create Lead') }}">
            <i class="ti ti-plus"></i>
        </a>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Bank') }}</th>
                                    <th>{{ __('Property Type') }}</th>
                                    <th>{{ __('Agent/Applicant') }}</th>
                                    <th>{{ __('Address') }}</th>
                                    <th>{{ __('Due Date') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th width="200px">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leads as $lead)
                                    <tr>
                                        <td>{{ $lead->id }}</td>
                                        <td>{{ $lead->bank->name ?? 'N/A' }}</td>
                                        <td>{{ $lead->propertyType->name ?? 'N/A' }}</td>
                                        <td>{{ $lead->agent_name }}</td>
                                        <td>{{ $lead->address }}</td>
                                        <td>
                                            @if($lead->due_date < date('Y-m-d') && $lead->status == 'PENDING')
                                                <span class="badge bg-danger">{{ $lead->due_date }} (Overdue)</span>
                                            @else
                                                {{ $lead->due_date }}
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusClass = [
                                                    'PENDING' => 'bg-warning',
                                                    'SURVEYED' => 'bg-info',
                                                    'COMPLETED' => 'bg-success',
                                                    'CANCELLED' => 'bg-danger',
                                                ][$lead->status] ?? 'bg-secondary';
                                            @endphp
                                            <span class="badge {{ $statusClass }}">{{ $lead->status }}</span>
                                        </td>
                                        <td class="Action">
                                            <span>
                                                <div class="action-btn bg-info ms-2">
                                                    <a href="{{ route('valuation-leads.show', $lead->id) }}" class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip" title="{{ __('View Details') }}">
                                                        <i class="ti ti-eye text-white"></i>
                                                    </a>
                                                </div>
                                                <div class="action-btn bg-primary ms-2">
                                                    <a href="{{ route('valuation-leads.history', $lead->id) }}" class="mx-3 btn btn-sm align-items-center" data-bs-toggle="tooltip" title="{{ __('Historical Valuation') }}">
                                                        <i class="ti ti-history text-white"></i>
                                                    </a>
                                                </div>
                                            </span>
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
