@extends('layouts.app')
@section('content')
<h1>Scan Item</h1>

@if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

<form method="POST" action="{{ route('scan.lookup') }}">
    @csrf
    <input type="text" name="barcode" id="barcode" autofocus
           class="form-control form-control-lg"
           placeholder="Scan barcode or type SKU…" autocomplete="off">
</form>

<script>
    // Re-focus input in case user clicked away
    setInterval(() => document.getElementById('barcode').focus(), 1500);
</script>
@endsection