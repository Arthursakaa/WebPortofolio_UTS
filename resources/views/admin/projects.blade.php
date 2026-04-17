@extends('admin.layouts.app')

@section('header', 'Manage Projects')

@section('content')
<div style="margin-bottom: 1.5rem;">
    <button class="btn" onclick="openModal('addProjectModal')"><i class="fas fa-plus"></i> Add New Project</button>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Title</th>
                <th>Tech Stack</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>
                    @if($project->thumbnail)
                        <img src="{{ str_starts_with($project->thumbnail, 'http') ? $project->thumbnail : asset($project->thumbnail) }}" width="60" style="border-radius: 6px;">
                    @else
                        No Image
                    @endif
                </td>
                <td>{{ $project->title }}</td>
                <td>
                    @if(is_array($project->tech_stack))
                        @foreach($project->tech_stack as $tech)
                            <span style="background:var(--bg-primary);padding:0.2rem 0.5rem;border-radius:4px;font-size:0.8rem;border:1px solid var(--border);">{{ $tech }}</span>
                        @endforeach
                    @endif
                </td>
                <td>{{ $project->year }}</td>
                <td>
                    <button class="btn btn-secondary" onclick="openEditModal({{ $project->id }}, '{{ addslashes($project->title) }}', '{{ addslashes($project->description) }}', '{{ is_array($project->tech_stack) ? implode(',', $project->tech_stack) : '' }}', {{ $project->year }}, '{{ $project->detail_link }}', '{{ $project->live_link }}')"><i class="fas fa-edit"></i></button>
                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Project Modal -->
<div class="modal" id="addProjectModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Project</h3>
            <button class="close-btn" onclick="closeModal('addProjectModal')">&times;</button>
        </div>
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Tech Stack (comma separated)</label>
                <input type="text" name="tech_stack" class="form-control" placeholder="e.g. Laravel, Vue, MySQL" required>
            </div>
            <div class="form-group">
                <label>Year</label>
                <input type="number" name="year" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Thumbnail Image</label>
                <input type="file" name="thumbnail" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label>Detail Link</label>
                <input type="url" name="detail_link" class="form-control">
            </div>
            <div class="form-group">
                <label>Live Link</label>
                <input type="url" name="live_link" class="form-control">
            </div>
            <button type="submit" class="btn" style="width: 100%;">Save Project</button>
        </form>
    </div>
</div>

<!-- Edit Project Modal -->
<div class="modal" id="editProjectModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Project</h3>
            <button class="close-btn" onclick="closeModal('editProjectModal')">&times;</button>
        </div>
        <form id="editProjectForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" id="edit_title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>Tech Stack (comma separated)</label>
                <input type="text" name="tech_stack" id="edit_tech_stack" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Year</label>
                <input type="number" name="year" id="edit_year" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Thumbnail Image (Leave blank to keep current)</label>
                <input type="file" name="thumbnail" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label>Detail Link</label>
                <input type="url" name="detail_link" id="edit_detail_link" class="form-control">
            </div>
            <div class="form-group">
                <label>Live Link</label>
                <input type="url" name="live_link" id="edit_live_link" class="form-control">
            </div>
            <button type="submit" class="btn" style="width: 100%;">Update Project</button>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, title, desc, tech, year, detail, live) {
        document.getElementById('editProjectForm').action = "/admin/projects/" + id;
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_description').value = desc;
        document.getElementById('edit_tech_stack').value = tech;
        document.getElementById('edit_year').value = year;
        document.getElementById('edit_detail_link').value = detail || '';
        document.getElementById('edit_live_link').value = live || '';
        openModal('editProjectModal');
    }
</script>
@endsection
