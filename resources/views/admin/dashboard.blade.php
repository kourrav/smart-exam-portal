@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info">
            <h5 class="alert-heading">Welcome, {{ Auth::user()->name }}!</h5>
            <p class="mb-0">You are logged in as <strong>{{ Auth::user()->roles->first()->name ?? 'User' }}</strong></p>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <!-- User Stats -->
    @role('super-admin')
    <div class="col-md-4 mb-3">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Users</h6>
                        <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                    </div>
                    <div class="text-primary">
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-success">
                        <i class="fas fa-check-circle"></i> {{ $stats['active_users'] }} Active
                    </small>
                    <small class="text-danger ms-2">
                        <i class="fas fa-times-circle"></i> {{ $stats['inactive_users'] }} Inactive
                    </small>
                </div>
            </div>
        </div>
    </div>
    @endrole

    <!-- Student Stats -->
    <div class="col-md-4 mb-3">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Students</h6>
                        <h2 class="mb-0">{{ $stats['total_students'] }}</h2>
                    </div>
                    <div class="text-success">
                        <i class="fas fa-user-graduate fa-3x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-success">
                        <i class="fas fa-check-circle"></i> {{ $stats['active_students'] }} Active
                    </small>
                    <small class="text-danger ms-2">
                        <i class="fas fa-times-circle"></i> {{ $stats['inactive_students'] }} Inactive
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-4 mb-3">
        <div class="card border-info">
            <div class="card-body">
                <h6 class="text-muted mb-3">Quick Actions</h6>
                <div class="d-grid gap-2">
                    @role('super-admin')
                    <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-user-plus"></i> Add New User
                    </a>
                    @endrole
                    <a href="{{ route('admin.students.create') }}" class="btn btn-sm btn-success">
                        <i class="fas fa-user-graduate"></i> Add New Student
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <!-- Recent Users -->
    @role('super-admin')
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Recent Users</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $user->roles->first()->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No users found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary mt-2">
                    View All Users <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    @endrole

    <!-- Recent Students -->
    <div class="{{ auth()->user()->hasRole('super-admin') ? 'col-md-6' : 'col-md-12' }} mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Recent Students</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Enrollment No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_students as $student)
                            <tr>
                                <td>{{ $student->enrollment_number }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>
                                    <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $student->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No students found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-outline-success mt-2">
                    View All Students <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection