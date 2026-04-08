@extends('layouts.admin')
@section('page-title')
    {{__('Active Property Survey')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item"><a href="{{route('auction.dashboard')}}">{{__('Auction Audit')}}</a></li>
    <li class="breadcrumb-item">{{__('Survey')}}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="row mb-4">
            <div class="col-lg-12">
                <h4>{{__('📍 Property: ')}} {{$lead->address}}</h4>
                <p class="text-muted">{{__('Bank: ')}} <strong>{{$lead->bank->name}}</strong> | {{__('Category: ')}} <strong>{{$lead->propertyType->name}}</strong></p>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <form action="{{ route('auction.submit', $lead->id) }}" method="POST" enctype="multipart/form-data" id="surveyForm">
                    @csrf
                    <input type="hidden" name="lat" id="lat">
                    <input type="hidden" name="long" id="long">
                    <div class="row">
                        @foreach($bankForm->fields as $field)
                            @if($field['type'] == 'section_header')
                                <div class="col-12 mt-4 mb-3 border-start border-4 border-primary ps-3 bg-light py-2 rounded-end">
                                    <h5 class="mb-0 text-primary font-weight-bold uppercase tracking-wider text-xs">{{ $field['label'] }}</h5>
                                </div>
                            @elseif($field['type'] == 'textarea')
                                <div class="col-12 form-group mb-4">
                                    <label class="form-label font-weight-bold text-muted text-xs uppercase">{{ $field['label'] }}</label>
                                    <textarea name="{{ $field['name'] }}" required class="form-control" rows="3"></textarea>
                                </div>
                            @elseif($field['type'] == 'file')
                                <div class="col-md-6 form-group mb-4">
                                    <label class="form-label font-weight-bold text-muted text-xs uppercase">{{ $field['label'] }}</label>
                                    <div class="input-group">
                                        <input type="file" name="{{ $field['name'] }}" required class="form-control">
                                    </div>
                                    <small class="text-muted">{{__('Recommended size: 800x600px')}}</small>
                                </div>
                            @elseif($field['type'] == 'number')
                                <div class="col-md-6 form-group mb-4">
                                    <label class="form-label font-weight-bold text-muted text-xs uppercase">{{ $field['label'] }}</label>
                                    <input type="number" step="0.01" name="{{ $field['name'] }}" required class="form-control">
                                </div>
                            @elseif($field['type'] == 'date')
                                <div class="col-md-6 form-group mb-4">
                                    <label class="form-label font-weight-bold text-muted text-xs uppercase">{{ $field['label'] }}</label>
                                    <input type="date" name="{{ $field['name'] }}" required class="form-control">
                                </div>
                            @else
                                <div class="col-md-6 form-group mb-4">
                                    <label class="form-label font-weight-bold text-muted text-xs uppercase">{{ $field['label'] }}</label>
                                    <input type="text" name="{{ $field['name'] }}" required class="form-control">
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                        <div class="text-muted text-xs">
                           <i class="ti ti-shield-lock text-success me-1"></i> {{__('Standard Bank Encryption Active')}}
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            {{__('Submit Final Survey →')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('surveyForm').addEventListener('submit', function(e) {
        if (!document.getElementById('lat').value) {
            e.preventDefault();
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('lat').value = position.coords.latitude;
                    document.getElementById('long').value = position.coords.longitude;
                    document.getElementById('surveyForm').submit();
                }, function(error) {
                    alert("Location access is required for survey submission.");
                });
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        }
    });
</script>
@endsection

