@extends('admin.layout')

@section('title', 'Promo (Dihapus)')

@section('content')
<div class="alert alert-warning">Fitur manajemen promo sudah dihapus dari aplikasi. Jika Anda membutuhkan fitur promo lagi, silakan tambahkan kembali melalui proses pengembangan.</div>
<a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">Kembali ke Menu</a>
@endsection
