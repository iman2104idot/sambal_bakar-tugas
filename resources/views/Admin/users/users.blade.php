@extends('Admin.template')

@section('title', 'Kelola Pengguna')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h4 class="fw-bold mb-1">Kelola Pengguna</h4>
        <p class="text-muted mb-4">Pengaturan hak akses pengguna website.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Hak Akses</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'super_admin')
                                    <span class="badge bg-danger">Super Admin</span>
                                @elseif($user->role === 'admin')
                                    <span class="badge bg-success">Admin</span>
                                @else
                                    <span class="badge bg-secondary">User</span>
                                @endif
                            </td>
                            <td>
                                @if($user->role === 'super_admin')
                                    <span class="text-muted">Dilindungi</span>
                                @elseif($user->role === 'admin')
                                    <form action="{{ route('admin.users.revoke', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Cabut akses Admin?')">
                                            Cabut Admin
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.approve', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-success"
                                            onclick="return confirm('Jadikan pengguna sebagai Admin?')">
                                            Jadikan Admin
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}

    </div>
</div>

@endsection