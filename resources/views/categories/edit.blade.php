@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container" style="max-width:560px;">

    <nav class="breadcrumb-nav">
        <a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Beranda</a>
        <span class="sep">/</span>
        <a href="{{ route('categories.index') }}">Kategori</a>
        <span class="sep">/</span>
        <span>Edit</span>
    </nav>

    <div class="page-header">
        <div>
            <h1>Edit Kategori</h1>
            <p>Perbarui nama kategori <strong>{{ $category->name }}</strong></p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card">
        @if($errors->any())
            <div class="error-box">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control"
                       value="{{ old('name', $category->name) }}" required autofocus>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn-primary flex-grow-1 justify-content-center">
                    <i class="fas fa-check"></i> Simpan Perubahan
                </button>
                <a href="{{ route('categories.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>

</div>
@endsection
