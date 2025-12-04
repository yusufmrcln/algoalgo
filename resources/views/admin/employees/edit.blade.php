@extends('admin.layout')

@section('title', 'Edit Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Karyawan: {{ $employee->name }}</h2>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $employee->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email (Opsional)</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $employee->email) }}">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Telepon (Opsional)</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}">
            </div>

            <div class="mb-3">
                <label for="position" class="form-label">Posisi</label>
                <input type="text" class="form-control" id="position" name="position" value="{{ old('position', $employee->position) }}">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Perbarui</button>
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
