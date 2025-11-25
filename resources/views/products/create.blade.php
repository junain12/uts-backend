<h1>Tambah Produk</h1>

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <label>Nama Produk:</label><br>
    <input type="text" name="name" value="{{ old('name') }}">
    @error('name') <div style="color:red">{{ $message }}</div> @enderror
    <br><br>

    <label>Harga:</label><br>
    <input type="number" name="price" value="{{ old('price') }}" step="0.01">
    @error('price') <div style="color:red">{{ $message }}</div> @enderror
    <br><br>

    <label>Stok:</label><br>
    <input type="number" name="stock" value="{{ old('stock') }}">
    @error('stock') <div style="color:red">{{ $message }}</div> @enderror
    <br><br>

    <button type="submit">Simpan</button>
    <a href="{{ route('products.index') }}">Kembali</a>
</form>
