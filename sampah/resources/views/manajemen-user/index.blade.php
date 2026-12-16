@extends('layouts.app')

@section('title', 'Manajemen User Admin')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 px-3">
        <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-users-cog me-2 text-primary"></i>Daftar User Admin</h5>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm px-3"><i class="fas fa-plus me-1"></i>Tambah User</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0" style="min-width: 480px;">
                <thead class="thead-light">
                    <tr>
                        <th class="px-3">Nama Lengkap</th>
                        <th class="px-3">Email / Username</th>
                        <th class="text-center px-3">Status</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="px-3 font-weight-bold text-dark">{{ $user->name }}</td>
                        <td class="px-3">{{ $user->email }}<br><small class="text-muted">{{ '@' . $user->username }}</small></td>
                        <td class="text-center px-3">
                            <span class="badge badge-{{ $user->is_active ? 'success' : 'secondary' }} px-2 py-1">{{ $user->is_active ? 'Aktif' : 'Non-Aktif' }}</span>
                        </td>
                        <td class="text-center px-3">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-xs btn-warning px-2" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.users.toggle-aktif', $user) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-xs btn-{{ $user->is_active ? 'secondary' : 'success' }} px-2" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">{{ $users->links() }}</div>
</div>
@endsection
