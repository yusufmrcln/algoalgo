@extends('admin.layout')

@section('title', 'Edit Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Promo: {{ $promo->title }}</h2>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.promos.update', $promo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Judul</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $promo->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" class="form-control">{{ old('description', $promo->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="menu_id" class="form-label">Menu (Opsional)</label>
                <select name="menu_id" id="menu_id" class="form-select">
                    <option value="">-- Semua / Tidak spesifik --</option>
                    @foreach($menus as $m)
                        <option value="{{ $m->id }}" {{ $promo->menu_id == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="discount_percent" class="form-label">Diskon (%)</label>
                <input type="number" name="discount_percent" id="discount_percent" class="form-control" value="{{ old('discount_percent', $promo->discount_percent) }}" min="0" max="100" step="0.01">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                                <div class="alert alert-warning">Fitur manajemen promo sudah dihapus dari aplikasi. Jika Anda membutuhkan fitur promo lagi, silakan tambahkan kembali melalui proses pengembangan.</div>
                                <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">Kembali ke Menu</a>
                </div>
