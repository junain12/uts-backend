<h1>Daftar Produk</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@if(count($products) == 0)
    <p>Belum ada produk.</p>
@else
    <ul>
        @foreach($products as $p)
            <li>
                {{ $p->name }} - Rp{{ $p->price }} (stok: {{ $p->stock }})

                {{-- tombol edit & hapus untuk admin --}}
                <a href="{{ route('products.edit', $p->id) }}">Edit</a>

                <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
@endif
