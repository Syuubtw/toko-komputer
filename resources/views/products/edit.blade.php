<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f7f9;
        }

        .form-wrapper {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            transition: 0.2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #3bb54a;
        }

        textarea {
            resize: vertical;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .image-preview {
            margin-top: 10px;
        }

        .image-preview img {
            width: 150px;
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 4px;
            background: #fff;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-update {
            background: #3bb54a;
            color: white;
        }

        .btn-back {
            text-decoration: none;
            color: #555;
            margin-left: 10px;
        }

        .error-box {
            background: #ffe5e5;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
            color: #b00020;
        }
    </style>
</head>
<body>

<div class="form-wrapper">

    <h1>Edit Produk</h1>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="name"
                   value="{{ old('name', $product->name) }}">
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="price"
                   value="{{ old('price', $product->price) }}">
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stock"
                   value="{{ old('stock', $product->stock) }}">
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar Saat Ini</label>
            @if($product->image)
                <div class="image-preview">
                    <img src="{{ asset('storage/' . $product->image) }}">
                </div>
            @else
                <small>Tidak ada gambar</small>
            @endif
        </div>

        <div class="form-group">
            <label>Ganti Gambar</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <button class="btn btn-update" type="submit">UPDATE</button>
        <a href="{{ route('products.index') }}" class="btn-back">← Kembali</a>

    </form>
</div>

</body>
</html>
