@extends('layouts.app')

@section('content')
<div class="container text-white pb-5">
    <h3>Create New Course</h3>
    <form id="courseForm" enctype="multipart/form-data">
        @csrf
        <div class="card bg-dark border-secondary p-4 mb-4" style="color: white">
            <div class="mb-3">
                <label>Course Title</label>
                <input type="text" name="title" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Feature Video (URL)</label>
                    <input type="text" name="feature_video" class="form-control bg-dark text-white border-secondary">
                </div>
            </div>
        </div>

        <h4 class="d-flex justify-content-between">
            Modules 
            <button type="button" class="btn btn-sm btn-primary" onclick="addModule()">+ Add Module</button>
        </h4>

        <div id="module-container"></div>

        <button type="submit" class="btn btn-success w-100 mt-4 py-2" id="submitBtn">Save Course</button>
    </form>
</div>

@push('scripts')
<script>
let moduleIndex = 0;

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


addModule();

document.getElementById('courseForm').onsubmit = async (e) => {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = 'Saving...';

    try {
        const res = await fetch("{{ route('courses.store') }}", {
            method: 'POST',
            body: new FormData(e.target),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data.success) {
            Swal.fire('Success', data.message, 'success').then(() => window.location.href = data.redirect);
        } else {
            Swal.fire('Error', data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = 'Save Course';
        }
    } catch (err) {
        Swal.fire('Error', 'Server error occurred', 'error');
        btn.disabled = false;
        btn.innerHTML = 'Save Course';
    }
};
</script>
@endpush
@endsection