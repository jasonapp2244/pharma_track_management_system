@extends('layouts.admin')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <h6 class="mb-0 text-uppercase">All Users</h6>
            <hr />

            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus"></i> Add New User
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="usersTable" class="table table-striped table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    {{-- <th>Profile</th> --}}
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        {{-- <td>
                                    @if ($user->profile_picture)
                                        <img src="{{ asset('storage/'.$user->profile_picture) }}" width="50" height="50" class="rounded-circle">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td> --}}
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role_type }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>
                                            <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $user->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="btn btn-sm btn-warning"><i class="bx bx-edit"></i></a>
                                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                                class="d-inline-block" onsubmit="return confirm('Delete this user?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('#usersTable').DataTable({
                order: [
                    [0, 'desc']
                ]
            });
        });
    </script>
@endsection
