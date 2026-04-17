@extends('admin.layouts.app')

@section('header', 'Manage Skills')

@section('content')
<div style="margin-bottom: 1.5rem;">
    <button class="btn" onclick="openModal('addSkillModal')"><i class="fas fa-plus"></i> Add New Skill</button>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Icon</th>
                <th>Name</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($skills as $skill)
            <tr>
                <td><i class="{{ $skill->icon }} fa-2x"></i></td>
                <td>{{ $skill->name }}</td>
                <td><span style="background:var(--bg-primary);padding:0.2rem 0.5rem;border-radius:4px;font-size:0.8rem;border:1px solid var(--border);">{{ $skill->category }}</span></td>
                <td>
                    <form action="{{ route('admin.skills.destroy', $skill->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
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

<!-- Add Skill Modal -->
<div class="modal" id="addSkillModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Skill</h3>
            <button class="close-btn" onclick="closeModal('addSkillModal')">&times;</button>
        </div>
        <form action="{{ route('admin.skills.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Skill Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control" required>
                    <option value="Frontend">Frontend</option>
                    <option value="Backend">Backend</option>
                    <option value="Database">Database</option>
                    <option value="AI/Machine Learning">AI/Machine Learning</option>
                    <option value="Tools">Tools</option>
                </select>
            </div>
            <div class="form-group">
                <label>FontAwesome Icon Class</label>
                <input type="text" name="icon" class="form-control" placeholder="e.g. fab fa-laravel">
            </div>
            <button type="submit" class="btn" style="width: 100%;">Save Skill</button>
        </form>
    </div>
</div>
@endsection
