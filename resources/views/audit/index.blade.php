@extends('layouts.staff')

@section('title', 'Audit Log')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Audit Log Aktivitas</h2>
            <p class="text-muted small mb-0">Catatan otomatis aktivitas Admin dan Operator.</p>
        </div>
    </div>

    <!-- Form Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('audit.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Filter Action</label>
                    <select name="action" class="form-select">
                        <option value="">Semua Action</option>
                        <option value="CREATE" @selected(request('action') == 'CREATE')>CREATE</option>
                        <option value="UPDATE" @selected(request('action') == 'UPDATE')>UPDATE</option>
                        <option value="DELETE" @selected(request('action') == 'DELETE')>DELETE</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Filter Module</label>
                    <select name="module" class="form-select">
                        <option value="">Semua Module</option>
                        <option value="Course" @selected(request('module') == 'Course')>Course</option>
                        <option value="Participant" @selected(request('module') == 'Participant')>Participant</option>
                        <option value="Enrollment" @selected(request('module') == 'Enrollment')>Enrollment</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('audit.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Audit Log -->
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light text-muted small">
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->user->name ?? 'System' }}</td>
                            <td>
                                @if($log->role === 'admin')
                                    <span class="badge bg-success">Admin</span>
                                @else
                                    <span class="badge bg-secondary">Operator</span>
                                @endif
                            </td>
                            <td>
                                @if($log->action === 'CREATE')
                                    <span class="badge bg-info text-dark">CREATE</span>
                                @elseif($log->action === 'UPDATE')
                                    <span class="badge bg-warning text-dark">UPDATE</span>
                                @else
                                    <span class="badge bg-danger">DELETE</span>
                                @endif
                            </td>
                            <td>{{ $log->module }}</td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $logs->links() }}
    </div>
</div>
@endsection