<h1>Edit Produk</h1>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Produk:</label><br>
    <input type="text" name="name" value="{{ old('name', $product->name) }}">
    @error('name') <div style="color:red">{{ $message }}</div> @enderror
    <br><br>

    <label>Harga:</label><br>
    <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}">
    @error('price') <div style="color:red">{{ $message }}</div> @enderror
    <br><br>

    <label>Stok:</label><br>
    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
    @error('stock') <div style="color:red">{{ $message }}</div> @enderror
    <br><br>

    <button type="submit">Update</button>
    <a href="{{ route('products.index') }}">Kembali</a>
</form>
