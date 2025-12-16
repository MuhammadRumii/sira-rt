@extends('layouts.app')

@section('title','Panel RT - Daftar Pengajuan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Pengajuan Surat</h4>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-hover">
    <thead>
        <tr>
            <th>#</th>
            <th>Pemohon</th>
            <th>Jenis</th>
            <th>Tgl</th>
            <th>Status</th>
            <th>Nomor</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->user->name }}<br><small>{{ $item->user->nik }}</small></td>
            <td>{{ $item->jenis_surat }}</td>
            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
            <td>
                <span class="badge bg-{{ $item->status == 'pending' ? 'warning' : ($item->status=='diproses'?'info':($item->status=='selesai'?'success':'danger')) }}">
                    {{ ucfirst($item->status) }}
                </span>
            </td>
            <td>{{ $item->nomor_surat ?? '-' }}</td>
            <td class="text-end">
                <a href="{{ route('rt.surat.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $data->links() }}
@endsection
