@extends('layout')
@section('content')
<h2>Edit Kategori</h2>

<form action="{{ route('categories.update',$category->id) }}" method="POST">
@csrf @method('PUT')
Nama: <input name="name" value="{{ $category->name }}"><br>
Deskripsi: <textarea name="description">{{ $category->description }}</textarea><br>
<button>Update</button>
</form>
@endsection
