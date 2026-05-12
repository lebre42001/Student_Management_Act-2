@extends('layouts.app')

@section('title', $student->full_name . ' — Student Details')
@section('page-title', 'Student Details')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('students.index') }}" class="text-decoration-none text-muted">All Students</a>
    </li>
    <li class="breadcrumb-item active">{{ $student->full_name }}</li>
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">

        <div class="card">
            {{-- Profile header --}}
            <div class="card-header"
                 style="background:linear-gradient(135deg,#124170 0%,#215B63 100%);
                        border-radius:14px 14px 0 0!important;padding:28px 24px;">
                <div class="d-flex align-items-center gap-4">
                    <div class="avatar"
                         style="width:70px;height:70px;font-size:1.5rem;
                                background:rgba(170,255,199,.2);
                                border:3px solid rgba(170,255,199,.5);
                                color:#AAFFC7;
                                flex-shrink:0;">
                        {{ strtoupper(substr($student->full_name, 0, 2)) }}
                    </div>
                    <div>
                        <h5 class="text-white fw-bold mb-1">{{ $student->full_name }}</h5>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span style="background:rgba(170,255,199,.2);color:#AAFFC7;
                                         font-family:'Fira Code',monospace;font-size:.78rem;
                                         padding:3px 10px;border-radius:20px;">
                                {{ $student->student_id }}
                            </span>
                            <span style="background:rgba(170,255,199,.2);color:#AAFFC7;
                                         font-size:.78rem;padding:3px 10px;border-radius:20px;">
                                {{ $student->year_level_label }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="px-4">

                    <div class="detail-field">
                        <div class="detail-label"><i class="bi bi-hash me-1"></i>Student ID</div>
                        <div class="detail-value">
                            <span class="id-badge">{{ $student->student_id }}</span>
                        </div>
                    </div>

                    <div class="detail-field">
                        <div class="detail-label"><i class="bi bi-person-fill me-1"></i>Full Name</div>
                        <div class="detail-value">{{ $student->full_name }}</div>
                    </div>

                    <div class="detail-field">
                        <div class="detail-label">
                            <i class="bi bi-journal-bookmark-fill me-1"></i>Course / Program
                        </div>
                        <div class="detail-value">{{ $student->course }}</div>
                    </div>

                    <div class="detail-field">
                        <div class="detail-label"><i class="bi bi-mortarboard-fill me-1"></i>Year Level</div>
                        <div class="detail-value">
                            <span class="year-badge">{{ $student->year_level_label }}</span>
                        </div>
                    </div>

                    <div class="detail-field">
                        <div class="detail-label"><i class="bi bi-envelope-fill me-1"></i>Email Address</div>
                        <div class="detail-value">
                            <a href="mailto:{{ $student->email }}"
                               class="text-decoration-none" style="color:#124170;">
                                {{ $student->email }}
                            </a>
                        </div>
                    </div>

                    <div class="detail-field">
                        <div class="detail-label"><i class="bi bi-clock-fill me-1"></i>Date Added</div>
                        <div class="detail-value" style="color:#64748b;">
                            {{ $student->created_at->format('F j, Y \a\t g:i A') }}
                        </div>
                    </div>

                    <div class="detail-field">
                        <div class="detail-label"><i class="bi bi-arrow-clockwise me-1"></i>Last Updated</div>
                        <div class="detail-value" style="color:#64748b;">
                            {{ $student->updated_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action footer --}}
            <div class="card-footer bg-transparent border-top p-3 d-flex gap-2">
                <a href="{{ route('students.edit', $student) }}"
                   class="btn fw-600 flex-fill"
                   style="background:#215B63;color:#AAFFC7;border:none;">
                    <i class="bi bi-pencil-fill me-1"></i>Edit Record
                </a>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary flex-fill">
                    <i class="bi bi-arrow-left me-1"></i>Back to List
                </a>
            </div>
        </div>

        {{-- Quick nav --}}
        @php
            $prev = \App\Models\Student::where('id', '<', $student->id)->orderBy('id','desc')->first();
            $next = \App\Models\Student::where('id', '>', $student->id)->orderBy('id','asc')->first();
        @endphp
        @if($prev || $next)
            <div class="d-flex justify-content-between mt-2">
                @if($prev)
                    <a href="{{ route('students.show', $prev) }}"
                       class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                        <i class="bi bi-chevron-left"></i>
                        <span style="max-width:120px;overflow:hidden;white-space:nowrap;
                                     text-overflow:ellipsis;">{{ $prev->full_name }}</span>
                    </a>
                @else
                    <div></div>
                @endif

                @if($next)
                    <a href="{{ route('students.show', $next) }}"
                       class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                        <span style="max-width:120px;overflow:hidden;white-space:nowrap;
                                     text-overflow:ellipsis;">{{ $next->full_name }}</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @endif
            </div>
        @endif

    </div>
</div>

@endsection
