@extends('rt.layouts.app')


@section('title', 'Panel RT - SIRA')

@section('content')
<h4>Daftar Pengajuan Surat Warga</h4>

<table class="table table-bordered mt-3">
    <tr>
        <th>Nama Warga</th>
        <th>Jenis Surat</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    @foreach($surats as $s)
    <tr>
        <td>{{ $s->user->name }}</td>
        <td>{{ $s->jenis_surat }}</td>
        <td>
            <span class="badge bg-{{ $s->status=='pending'?'warning':($s->status=='diproses'?'info':($s->status=='selesai'?'success':'danger')) }}">
                {{ ucfirst($s->status) }}
            </span>
        </td>
        <td>
            <form action="{{ route('rt.surat.status', $s->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status" class="form-select form-select-sm d-inline w-auto">
                    <option value="diproses" {{ $s->status=='diproses'?'selected':'' }}>Diproses</option>
                    <option value="selesai" {{ $s->status=='selesai'?'selected':'' }}>Selesai</option>
                </select>
                <button class="btn btn-sm btn-primary">Update</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
