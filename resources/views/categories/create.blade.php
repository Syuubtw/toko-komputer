@extends('layout')
@section('content')
<h2>Tambah Kategori</h2>

<form action="{{ route('categories.store') }}" method="POST">
@csrf
Nama: <input name="name"><br>
Deskripsi: <textarea name="description"></textarea><br>
<button>Simpan</button>
</form>
@endsection
