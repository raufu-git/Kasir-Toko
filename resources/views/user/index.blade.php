@extends('layouts.main', ['title' => 'User'])
@section('title-content')
<i class="fas fa-user-tie mr-2"></i> User
@endsection

@section('content')
<div class="card card-orange card-outline">
   <div class="card-header form-inline">
        <a href="{{ route('user.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Tambah User
        </a>

        <div class="ml-2">
            <a href="{{ route('user.index', array_merge(request()->all(), ['sort' => $sort === 'asc' ? 'desc' : 'asc'])) }}"
            class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-sort"></i> {{ $sort === 'asc' ? 'Terbaru Dulu' : 'Terlama Dulu' }}
            </a>
        </div>

        <form action="" method="get" class="ml-auto" id="searchForm">
            <div class="input-group">
                <input type="text" class="form-control" id="searchInput" name="search" 
                    value="{{ request()->search }}" placeholder="Nama, Username, Role">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $key => $user)
                <tr class="text-center">
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->role }}</td>
                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('user.edit', ['user' => $user->id,]) }}" class="btn btn-xs text-success p-0 mr-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" data-toggle="modal" data-target="#modalDelete" data-url="{{ route('user.destroy', ['user' => $user->id,]) }}" 
                        class="btn btn-xs text-danger p-0 btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada data ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $users->links('vendor.pagination.bootstrap-4') }}
    </div>
</div>
@endsection

@push('modals')
<x-modal-delete />
@endpush

@push('scripts')
<script>
    let typingTimer;
    const input = document.getElementById('searchInput');
    const form = document.getElementById('searchForm');

    if (input && form) {
        input.addEventListener('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                form.submit();
            }, 1000); // tunggu 0.5 detik setelah berhenti ngetik
        });
    }
</script>
@endpush