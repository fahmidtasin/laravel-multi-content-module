@extends('layouts.app')

@section('content')
<div class="container text-white pb-5">
    <h3>Edit Course: {{ $course->title }}</h3>
    <form id="editForm">
        @csrf
        @method('PUT')
        <div class="card bg-dark border-secondary p-4 mb-4" style="color: white">
            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" value="{{ $course->title }}" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Description</label>
                    <input type="text" name="description" value="{{ $course->description }}" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <input type="text" name="category" value="{{ $course->category }}" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Update Feature Video (URL)</label>
                    <input type="text" name="feature_video" value="{{ $course->feature_video }}" class="form-control bg-dark text-white border-secondary">
                </div>
            </div>
        </div>

        <h4>Modules <button type="button" class="btn btn-sm btn-primary" onclick="addModule()">+ Add</button></h4>
        <div id="module-container">
            @foreach($course->modules as $mIdx => $module)
            <div class="card bg-dark border-info p-3 mb-3 module-item" data-index="{{ $mIdx }}">
                <div class="d-flex justify-content-between mb-2">
                    <input type="text" name="modules[{{ $mIdx }}][title]" value="{{ $module->title }}" class="form-control form-control-sm w-75" required>
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.module-item').remove()">Remove</button>
                </div>
                <div class="content-container ms-4 mt-2">
                    @foreach($module->contents as $cIdx => $content)
                    <div class="input-group input-group-sm mb-2">
                        <select name="modules[{{ $mIdx }}][contents][{{ $cIdx }}][type]" class="form-select bg-dark text-white border-secondary" style="max-width: 100px;">
                            @foreach(['text','image','video','link','pdf'] as $type)
                            <option value="{{ $type }}" {{ $content->type == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="modules[{{ $mIdx }}][contents][{{ $cIdx }}][value]" value="{{ $content->value }}" class="form-control bg-dark text-white border-secondary" required>
                        <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">×</button>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-outline-success mt-2" onclick="addContent({{ $mIdx }}, this)">+ Add Content</button>
            </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-warning w-100 mt-4" id="updateBtn">Update Course</button>
    </form>
</div>

@push('scripts')
<script>
let moduleIndex = {{ count($course->modules) }};

function addModule() {
    const div = document.createElement('div');
    div.className = 'card bg-dark border-info p-3 mb-3 module-item';
    div.dataset.index = moduleIndex;
    div.innerHTML = `
        <div class="d-flex justify-content-between mb-2">
            <input type="text" name="modules[${moduleIndex}][title]" class="form-control form-control-sm w-75" placeholder="Module Title" required>
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.module-item').remove()">Remove</button>
        </div>
        <div class="content-container ms-4 mt-2"></div>
        <button type="button" class="btn btn-sm btn-outline-success mt-2" onclick="addContent(${moduleIndex}, this)">+ Add Content</button>
    `;
    document.getElementById('module-container').appendChild(div);
    moduleIndex++;
}

function addContent(mIdx, btn) {
   const container = btn.previousElementSibling;
    const cIdx = container.children.length;
    const div = document.createElement('div');
    div.className = 'input-group input-group-sm mb-2';
    div.innerHTML = `
        <select name="modules[${mIdx}][contents][${cIdx}][type]" class="form-select bg-dark text-white border-secondary" style="max-width: 100px;">
            <option value="text">Text</option>
            <option value="image">Image</option>
            <option value="video">Video</option>
            <option value="link">Link</option>
            <option value="pdf">PDF</option>
        </select>
        <input type="text" name="modules[${mIdx}][contents][${cIdx}][value]" class="form-control bg-dark text-white border-secondary" placeholder="Content value/URL" required>
        <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">×</button>
    `;
    container.appendChild(div);
}

document.getElementById('editForm').onsubmit = async (e) => {
    e.preventDefault();
    const btn = document.getElementById('updateBtn');
    btn.disabled = true;
    
    try {
        const res = await fetch("{{ route('courses.update', $course->id) }}", {
            method: 'POST',
            body: new FormData(e.target),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data.success) {
            Swal.fire('Updated!', data.message, 'success').then(() => window.location.href = data.redirect);
        } else {
            Swal.fire('Error', 'Update failed', 'error');
            btn.disabled = false;
        }
    } catch (err) {
        Swal.fire('Error', 'Something went wrong', 'error');
        btn.disabled = false;
    }
};
</script>
@endpush
@endsection