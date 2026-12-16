@extends('layouts.app')

@section('title', isset($rt) ? 'Edit Data RT' : 'Tambah Data RT')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 col-lg-6 mx-auto">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-home text-info me-2"></i>{{ isset($rt) ? 'Edit Data RT' : 'Tambah Data RT' }}</h5>
            </div>
            <div class="card-body p-3 p-md-4">
                <form method="POST" action="{{ isset($rt) ? route('admin.rt.update', $rt) : route('admin.rt.store') }}">
                    @csrf
                    @if (isset($rt))
                        @method('PUT')
                    @endif

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">Pilih RW <span class="text-danger">*</span></label>
                        <select name="rw_id" class="form-control custom-select" required>
                            <option value="">-- Pilih RW --</option>
                            @foreach ($rws as $rw)
                                <option value="{{ $rw->id }}" {{ (isset($rt) && $rt->rw_id == $rw->id) ? 'selected' : '' }}>{{ $rw->nama_rw }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">Nama RT <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rt" class="form-control" value="{{ isset($rt) ? $rt->nama_rt : old('nama_rt') }}" placeholder="e.g. RT 01" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">Nama Ketua RT</label>
                        <input type="text" name="ketua_nama" class="form-control" value="{{ isset($rt) ? $rt->ketua_nama : old('ketua_nama') }}" placeholder="Nama Ketua RT...">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">No. HP / WhatsApp Ketua RT</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ isset($rt) ? $rt->no_hp : old('no_hp') }}" placeholder="e.g. 081234567890">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold text-dark mb-1">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan...">{{ isset($rt) ? $rt->keterangan : old('keterangan') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.rt.index') }}" class="btn btn-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
