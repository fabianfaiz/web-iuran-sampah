@extends('layouts.app')

@section('title', isset($rw) ? 'Edit Data RW' : 'Tambah Data RW')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 col-lg-6 mx-auto">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-map-marked-alt text-primary me-2"></i>{{ isset($rw) ? 'Edit Data RW' : 'Tambah Data RW' }}</h5>
            </div>
            <div class="card-body p-3 p-md-4">
                <form method="POST" action="{{ isset($rw) ? route('admin.rw.update', $rw) : route('admin.rw.store') }}">
                    @csrf
                    @if (isset($rw))
                        @method('PUT')
                    @endif

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">Nama RW <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rw" class="form-control" value="{{ isset($rw) ? $rw->nama_rw : old('nama_rw') }}" placeholder="e.g. RW 01" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">Nama Ketua RW</label>
                        <input type="text" name="ketua_nama" class="form-control" value="{{ isset($rw) ? $rw->ketua_nama : old('ketua_nama') }}" placeholder="Nama Ketua RW...">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">No. HP / WhatsApp Ketua RW</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ isset($rw) ? $rw->no_hp : old('no_hp') }}" placeholder="e.g. 081234567890">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold text-dark mb-1">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan...">{{ isset($rw) ? $rw->keterangan : old('keterangan') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.rw.index') }}" class="btn btn-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
