@extends('layouts.app')

@section('title','Riwayat Pengajuan - SIRA')

@section('content')
<div class="container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Pengajuan Surat</h4>
            <p class="text-muted mb-0">
                Daftar seluruh surat yang pernah Anda ajukan di SIRA
            </p>
        </div>

        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary">
            ← Kembali
        </a>
    </div>

    {{-- TABLE CARD --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($surats as $s)
                    <tr>
                        <td class="fw-medium">{{ $s->jenis_surat }}</td>

                        <td>
                            <span class="badge rounded-pill bg-{{
                                $s->status=='pending' ? 'warning' :
                                ($s->status=='proses' ? 'info' :
                                ($s->status=='selesai' ? 'success' : 'danger'))
                            }}">
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>

                        <td>{{ $s->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('surat.show', $s->id) }}"
                            class="btn btn-sm btn-info"
                            title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>

                            @if($s->status != 'selesai')
                                <a href="{{ route('surat.edit', $s->id) }}"
                                class="btn btn-sm btn-warning"
                                title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endif

                            @if($s->status == 'selesai')
                                <a href="{{ route('surat.download', $s->id) }}"
                                class="btn btn-sm btn-success"
                                title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                            @endif
                        </td>


                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada pengajuan surat
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $surats->links() }}
    </div>

</div>
@endsection
