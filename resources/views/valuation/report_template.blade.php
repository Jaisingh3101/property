<!DOCTYPE html>
<html>
<head>
    <title>{{__('Valuation Report')}}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{__('Valuation Report')}}</h1>
        <p><strong>{{__('Address:')}}</strong> {{ $lead->address }}</p>
        <p><strong>{{__('Bank:')}}</strong> {{ $lead->bank->name }} | <strong>{{__('Property:')}}</strong> {{ $lead->propertyType->name }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>{{__('Field')}}</th>
                <th>{{__('Value')}}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $key => $value)
                @if($key == '_token') @continue @endif
                <tr>
                    <td>{{ str_replace('_', ' ', strtoupper($key)) }}</td>
                    <td>
                        @if(is_string($value) && (strpos($value, '/storage/') !== false))
                            {{__('[Image]')}}
                        @else
                            {{ $value }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
