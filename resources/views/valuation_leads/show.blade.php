@extends('layouts.admin')
@section('page-title')
    {{ __('Valuation Submission') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('valuation-leads.index') }}">{{ __('Valuation Leads') }}</a></li>
    <li class="breadcrumb-item">{{ __('Submission') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5>{{ __('Property Details') }}</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>{{ __('Applicant') }}:</strong>
                            <span>{{ $lead->agent_name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>{{ __('Bank') }}:</strong>
                            <span>{{ $lead->bank->name ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>{{ __('Address') }}:</strong>
                            <span>{{ $lead->address }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>{{ __('Due Date') }}:</strong>
                            <span>{{ $lead->due_date }}</span>
                        </li>
                         <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>{{ __('Status') }}:</strong>
                            <span class="badge bg-primary">{{ $lead->status }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5>{{ __('Historical Reference') }}</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">{{ __('Price history for searches matching this address area.') }}</p>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Coords') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $h)
                                    <tr>
                                        <td>{{ $h->valuation_date }}</td>
                                        <td>${{ number_format($h->amount, 2) }}</td>
                                        <td>{{ round($h->latitude, 3) }}, {{ round($h->longitude, 3) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">{{ __('No previous history found.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-12 mt-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>{{ __('Submit Survey Data') }}</h5>
                    <button type="button" class="btn btn-sm btn-info" onclick="captureLocation()">
                        <i class="ti ti-location"></i> {{ __('Capture Live GPS') }}
                    </button>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('valuation-leads.submit', $lead->id) }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="form-label">{{ __('Market Value') }}</label>
                                <input type="number" step="0.01" class="form-control" name="amount" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">{{ __('Latitude') }}</label>
                                <input type="text" class="form-control" name="lat" id="survey_lat" readonly required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">{{ __('Longitude') }}</label>
                                <input type="text" class="form-control" name="long" id="survey_long" readonly required>
                            </div>
                            <div class="col-md-12 form-group">
                                <label class="form-label">{{ __('Survey Observations/Data') }}</label>
                                <textarea class="form-control" name="data" rows="5" placeholder="Include structural details, nearby landmarks, etc."></textarea>
                            </div>
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-success">{{ __('Submit Valuation') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function captureLocation() {
            if ("geolocation" in navigator) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('survey_lat').value = position.coords.latitude;
                    document.getElementById('survey_long').value = position.coords.longitude;
                    show_toastr('Success', 'GPS Captured Successfully', 'success');
                }, function(error) {
                    show_toastr('Error', 'Unable to capture GPS: ' + error.message, 'error');
                });
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        }
    </script>
@endsection
