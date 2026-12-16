@extends('layouts.app')

@section('title', isset($user) ? 'Edit User' : 'Tambah User Admin')

@section('content')
<div class="row">
    <div class="col-12 col-md-10 col-lg-8 mx-auto">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-user-cog text-primary me-2"></i>{{ isset($user) ? 'Edit User' : 'Tambah User Admin' }}</h5>
            </div>
            <div class="card-body p-3 p-md-4">
                <form method="POST" action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
                    @csrf
                    @if (isset($user))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ isset($user) ? $user->name : old('name') }}" placeholder="Nama lengkap..." required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}" value="{{ isset($user) ? $user->username : old('username') }}" placeholder="Username..." required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" value="{{ isset($user) ? $user->email : old('email') }}" placeholder="email@desa.id" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">No. HP / WA</label>
                            <input type="text" name="phone" class="form-control" value="{{ isset($user) ? $user->phone : old('phone') }}" placeholder="08xxx...">
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Password {!! isset($user) ? '<small class="text-muted font-weight-normal">(Kosongkan jika tidak diubah)</small>' : '<span class="text-danger">*</span>' !!}</label>
                            <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" {{ isset($user) ? '' : 'required' }} placeholder="******">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="******">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold"><i class="fas fa-save me-1"></i>Simpan User</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
