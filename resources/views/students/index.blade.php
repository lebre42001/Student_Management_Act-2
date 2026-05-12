@extends('layouts.app')

@section('title', 'All Students — Student Management System')
@section('page-title', 'Student Records')

@section('breadcrumb')
    <li class="breadcrumb-item active">All Students</li>
@endsection

@section('content')

{{-- ── Stat cards ── --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#124170,#215B63);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ \App\Models\Student::count() }}</div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#215B63,#67C090);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ \App\Models\Student::distinct('course')->count('course') }}</div>
                    <div class="stat-label">Courses</div>
                </div>
                <div class="stat-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#124170,#67C090);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ \App\Models\Student::whereDate('created_at', today())->count() }}</div>
                    <div class="stat-label">Added Today</div>
                </div>
                <div class="stat-icon"><i class="bi bi-person-plus-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#215B63,#124170);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ \App\Models\Student::where('year_level', 1)->count() }}</div>
                    <div class="stat-label">1st Year Students</div>
                </div>
                <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- ── Table card ── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h6 class="mb-0 fw-bold" style="color:#0f172a;">
                <i class="bi bi-table me-2 text-primary"></i>Student List
            </h6>
            <p class="text-muted mb-0" style="font-size:.78rem;">
                Showing {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }}
                of {{ $students->total() }} records
            </p>
        </div>
        {{-- Search --}}
        <form method="GET" action="{{ route('students.index') }}" class="d-flex gap-2">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search students…"
                   class="form-control form-control-sm"
                   style="min-width:220px;">
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="card-body p-0">
        @if($students->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Email Address</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">
                                {{ $students->firstItem() + $index }}
                            </td>
                            <td>
                                <span class="id-badge">{{ $student->student_id }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar" style="width:30px;height:30px;font-size:.65rem;">
                                        {{ strtoupper(substr($student->full_name, 0, 2)) }}
                                    </div>
                                    <span class="fw-600">{{ $student->full_name }}</span>
                                </div>
                            </td>
                            <td style="color:#374151;">{{ $student->course }}</td>
                            <td>
                                <span class="year-badge">{{ $student->year_level_label }}</span>
                            </td>
                            <td style="color:#6b7280;font-size:.85rem;">
                                <a href="mailto:{{ $student->email }}"
                                   class="text-decoration-none text-muted">
                                    {{ $student->email }}
                                </a>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    {{-- View --}}
                                    <a href="{{ route('students.show', $student) }}"
                                       class="btn-action view" title="View Details">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('students.edit', $student) }}"
                                       class="btn-action edit" title="Edit Record">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    {{-- Delete --}}
                                    <form action="{{ route('students.destroy', $student) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete {{ addslashes($student->full_name) }}? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" title="Delete Record">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($students->hasPages())
                <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="text-muted" style="font-size:.8rem;">
                        Page {{ $students->currentPage() }} of {{ $students->lastPage() }}
                    </div>
                    {{ $students->links('pagination::bootstrap-5') }}
                </div>
            @endif

        @else
            <div class="text-center py-5">
                <i class="bi bi-people" style="font-size:3rem;color:#cbd5e1;"></i>
                <h6 class="mt-3 text-muted">No student records found</h6>
                <p class="text-muted" style="font-size:.85rem;">
                    @if(request('search'))
                        No results match "<strong>{{ request('search') }}</strong>".
                        <a href="{{ route('students.index') }}">Clear search</a>
                    @else
                        Get started by adding your first student record.
                    @endif
                </p>
                @if(!request('search'))
                    <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Add Student
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

@endsection
