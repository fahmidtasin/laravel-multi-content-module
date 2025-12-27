@extends('layouts.app')

@section('content')
<div class="container text-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ New Course</a>
    </div>

    <div class="row" id="course-list">
        @forelse ($courses as $course)
        <div class="col-md-6 mb-3" id="course-row-{{ $course->id }}">
            <div class="card bg-dark border-secondary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h5 class="text-info">{{ $course->title }}</h5>
                        <span class="badge bg-secondary">{{ $course->category ?? 'General' }}</span>
                    </div>
                    <p class="text-light opacity-75 small">{{ Str::limit($course->description, 100) }}</p>
                    
                    <div class="mt-3 d-flex gap-2">
                        <button onclick="viewCourse({{ $course->id }})" class="btn btn-sm btn-outline-info">View</button>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                        <button onclick="deleteCourse({{ $course->id }})" class="btn btn-sm btn-danger">Delete</button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <h4 class="text-muted">No courses found.</h4>
        </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
async function deleteCourse(id) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: "All modules and contents will be deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });

    if (result.isConfirmed) {
        try {
            const res = await fetch(`/courses/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({ '_method': 'DELETE' })
            });
            const data = await res.json();
            if (data.success) {
                document.getElementById(`course-row-${id}`).remove();
                Swal.fire('Deleted!', data.message, 'success');
            }
        } catch (err) {
            Swal.fire('Error', 'Could not delete course', 'error');
        }
    }
}

async function viewCourse(id) {
    const res = await fetch(`/courses/${id}`);
    const course = await res.json();
    
    const modulesHtml = course.modules?.length ? 
        course.modules.map(m => `
            <div class="module-item">
                <strong>${m.title}</strong>
                <div class="ms-3">
                    ${m.contents?.map(c => `
                        <div class="small">
                            <span class="badge bg-secondary">${c.type}</span>
                            ${c.value}
                        </div>
                    `).join('') || '<small class="text-muted">No contents</small>'}
                </div>
            </div>
        `).join('') : 
        '<p class="text-muted">No modules</p>';
    
    Swal.fire({
        title: course.title,
        html: `
            <div class="text-start">
                <p><strong>Category:</strong> ${course.category || 'N/A'}</p>
                <p><strong>Description:</strong> ${course.description || 'None'}</p>
                <hr>
                <h6>Modules</h6>
                <div style="max-height:300px; overflow-y:auto;">${modulesHtml}</div>
            </div>
        `,
        width: '600px'
    });
}
</script>
@endpush
@endsection