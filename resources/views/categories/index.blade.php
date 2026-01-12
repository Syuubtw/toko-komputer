@extends('layout')
@section('content')
<h2>Daftar Kategori</h2>
<a href="{{ route('categories.create') }}">Tambah</a><br><br>

<table border="1" cellpadding="8">
<tr><th>Nama</th><th>Aksi</th></tr>
@foreach($categories as $c)
<tr>
<td>{{ $c->name }}</td>
<td>
<a href="{{ route('categories.edit',$c->id) }}">Edit</a>
<form action="{{ route('categories.destroy',$c->id) }}" method="POST" style="display:inline">
@csrf @method('DELETE')
<button>Hapus</button>
</form>
</td>
</tr>
@endforeach
</table>
@endsection
