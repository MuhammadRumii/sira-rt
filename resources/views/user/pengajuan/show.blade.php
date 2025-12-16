@extends('layouts.app')

@section('title','Detail Surat')

@section('content')
<h4 class="fw-bold mb-3">Detail Surat</h4>

<p><strong>Jenis Surat:</strong> {{ $surat->jenis_surat }}</p>
<p><strong>Status:</strong> {{ ucfirst($surat->status) }}</p>
@endsection
