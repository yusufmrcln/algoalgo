@extends('admin.layout')

@section('title', 'Daftar Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Karyawan</h2>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Tambah Karyawan</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="search" name="q" class="form-control" placeholder="Cari nama atau posisi..." value="{{ request('q') }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i> Cari</button>
        @if(request('q'))
            <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->position }}</td>
                    <td>{{ $employee->phone }}</td>
                    <td>{{ ucfirst($employee->status) }}</td>
                    <td>
                        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus karyawan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $employees->links() }}
    </div>
</div>
@endsection
