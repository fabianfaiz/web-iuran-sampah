@extends('layouts.app')

@section('title', isset($warga) ? 'Edit Data Warga' : 'Tambah Warga Baru')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3 px-3">
        <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-users text-primary me-2"></i>Form Data Warga</h5>
    </div>
    <div class="card-body p-3 p-md-4">
        <form method="POST" action="{{ isset($warga) ? route('admin.warga.update', $warga) : route('admin.warga.store') }}">
            @csrf
            @if (isset($warga))
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-dark mb-1">RT / RW <span class="text-danger">*</span></label>
                    <select name="rt_id" class="form-control custom-select {{ $errors->has('rt_id') ? 'is-invalid' : '' }}" required>
                        <option value="">-- Pilih RT / RW --</option>
                        @foreach($rts as $rt)
                            <option value="{{ $rt->id }}" {{ (isset($warga) && $warga->rt_id == $rt->id) ? 'selected' : '' }}>
                                {{ $rt->nama_rt }} / {{ $rt->rw->nama_rw ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('rt_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-dark mb-1">Nama Kepala Keluarga <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kepala_keluarga" class="form-control {{ $errors->has('nama_kepala_keluarga') ? 'is-invalid' : '' }}"
                           value="{{ isset($warga) ? $warga->nama_kepala_keluarga : old('nama_kepala_keluarga') }}" placeholder="Nama Kepala Keluarga..." required>
                    @error('nama_kepala_keluarga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-dark mb-1">Kategori Tarif <span class="text-danger">*</span></label>
                    <select name="kategori_tarif_id" class="form-control custom-select {{ $errors->has('kategori_tarif_id') ? 'is-invalid' : '' }}" required>
                        <option value="">-- Pilih Kategori Tarif --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}"
                                {{ (isset($warga) && $warga->kategori_tarif_id == $k->id) ? 'selected' : '' }}>
                                {{ $k->nama_kategori }} ({{ $k->tarif }})
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_tarif_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-dark mb-1">Tarif Bulanan (Rp) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text font-weight-bold">Rp</span></div>
                        <input type="number" name="tarif_bulanan" class="form-control {{ $errors->has('tarif_bulanan') ? 'is-invalid' : '' }}"
                               value="{{ isset($warga) ? $warga->tarif_bulanan : old('tarif_bulanan') }}" min="0" step="1000" placeholder="10000" required>
                        @error('tarif_bulanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <small class="text-muted">Masukkan nilai tarif bulanan spesifik untuk warga ini.</small>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-dark mb-1">Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="{{ isset($warga) ? $warga->alamat : old('alamat') }}" placeholder="Alamat rumah...">
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label class="form-label font-weight-bold text-dark mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ isset($warga) ? $warga->no_hp : old('no_hp') }}" placeholder="08xxx...">
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label font-weight-bold text-dark mb-1">Keterangan Tambahan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan khusus...">{{ isset($warga) ? $warga->keterangan : old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary px-4 font-weight-bold"><i class="fas fa-save me-1"></i>Simpan</button>
                <a href="{{ route('admin.warga.index') }}" class="btn btn-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
