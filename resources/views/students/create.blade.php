@extends('layouts.app')

@section('title', 'Add New Student — Student Management System')
@section('page-title', 'Add New Student')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('students.index') }}" class="text-decoration-none text-muted">All Students</a>
    </li>
    <li class="breadcrumb-item active">Add New</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">

        {{-- Validation errors --}}
        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Please fix the following errors:</strong>
                </div>
                <ul class="mb-0 ps-3" style="font-size:.85rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:42px;height:42px;background:#d6f0e8;border-radius:10px;
                                display:flex;align-items:center;justify-content:center;
                                color:#215B63;font-size:1.2rem;">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold" style="color:#0f172a;">Student Information</h6>
                        <p class="mb-0 text-muted" style="font-size:.78rem;">
                            Fill in all fields to register a new student
                        </p>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('students.store') }}" method="POST" novalidate>
                    @csrf

                    {{-- Row 1: Student ID + Year Level --}}
                    <div class="row g-3 mb-3">
                        <div class="col-sm-7">
                            <label for="student_id" class="form-label">
                                Student ID <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"
                                      style="border-radius:8px 0 0 8px;">
                                    <i class="bi bi-hash text-muted"></i>
                                </span>
                                <input type="text"
                                       id="student_id"
                                       name="student_id"
                                       class="form-control border-start-0 @error('student_id') is-invalid @enderror"
                                       value="{{ old('student_id') }}"
                                       placeholder="e.g. 2024-00123"
                                       maxlength="20"
                                       style="border-radius:0 8px 8px 0;"
                                       required>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Unique identifier (max 20 characters)</div>
                        </div>

                        <div class="col-sm-5">
                            <label for="year_level" class="form-label">
                                Year Level <span class="text-danger">*</span>
                            </label>
                            <select id="year_level"
                                    name="year_level"
                                    class="form-select @error('year_level') is-invalid @enderror"
                                    required>
                                <option value="" disabled {{ old('year_level') ? '' : 'selected' }}>Select…</option>
                                @foreach(['1st Year','2nd Year','3rd Year','4th Year','5th Year'] as $i => $label)
                                    <option value="{{ $i + 1 }}"
                                        {{ old('year_level') == ($i + 1) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('year_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Full Name --}}
                    <div class="mb-3">
                        <label for="full_name" class="form-label">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"
                                  style="border-radius:8px 0 0 8px;">
                                <i class="bi bi-person-fill text-muted"></i>
                            </span>
                            <input type="text"
                                   id="full_name"
                                   name="full_name"
                                   class="form-control border-start-0 @error('full_name') is-invalid @enderror"
                                   value="{{ old('full_name') }}"
                                   placeholder="Last Name, First Name Middle Initial"
                                   maxlength="100"
                                   style="border-radius:0 8px 8px 0;"
                                   required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Course --}}
                    <div class="mb-3">
                        <label for="course" class="form-label">
                            Course / Program <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"
                                  style="border-radius:8px 0 0 8px;">
                                <i class="bi bi-journal-bookmark-fill text-muted"></i>
                            </span>
                            <input type="text"
                                   id="course"
                                   name="course"
                                   class="form-control border-start-0 @error('course') is-invalid @enderror"
                                   value="{{ old('course') }}"
                                   placeholder="e.g. Bachelor of Science in Information Technology"
                                   maxlength="100"
                                   style="border-radius:0 8px 8px 0;"
                                   required>
                            @error('course')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            Email Address <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"
                                  style="border-radius:8px 0 0 8px;">
                                <i class="bi bi-envelope-fill text-muted"></i>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control border-start-0 @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="student@university.edu.ph"
                                   maxlength="150"
                                   style="border-radius:0 8px 8px 0;"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Must be a valid and unique email address.</div>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill fw-600">
                            <i class="bi bi-save-fill me-1"></i>Save Student Record
                        </button>
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Helper note --}}
        <p class="text-muted text-center mt-3" style="font-size:.78rem;">
            <i class="bi bi-info-circle me-1"></i>
            Fields marked with <span class="text-danger">*</span> are required.
        </p>
    </div>
</div>

@endsection
