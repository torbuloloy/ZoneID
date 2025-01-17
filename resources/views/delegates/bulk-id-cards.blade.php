<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delegate ID Cards</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .id-card {
            width: 3.375in;
            height: 2.125in;
            border: 1px solid #000;
            padding: 10px;
            margin: 0 auto;
            position: relative;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .delegate-info {
            margin-left: 20px;
        }
        .photo-placeholder {
            width: 1in;
            height: 1in;
            border: 1px dashed #000;
            position: absolute;
            right: 20px;
            top: 40px;
            text-align: center;
            line-height: 1in;
        }
    </style>
</head>
<body>
@foreach($delegates as $delegate)
    <div class="id-card">
        <div class="header">
            <h2>DELEGATE ID CARD</h2>
        </div>

        <div class="delegate-info">
            <p><strong>ID:</strong> {{ str_pad($delegate->id, 4, '0', STR_PAD_LEFT) }}</p>
            <p><strong>Name:</strong> {{ $delegate->last_name }}, {{ $delegate->first_name }} {{ $delegate->middle_name }}</p>
            <p><strong>Church:</strong> {{ $delegate->church }}</p>
            <p><strong>Circuit:</strong> {{ $delegate->circuit }}</p>
        </div>

{{--        <div class="photo-placeholder">--}}
{{--            Photo--}}
{{--        </div>--}}
    </div>
    @if(!$loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
</body>
</html>
