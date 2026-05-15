<div class="d-flex gap-2 mt-auto">
    <button class="btn btn-primary btn-sm w-100" data-bs-toogle="modal"
        data-bs-target="#editProdukModal{{ $item->product_id }}">update</button>
    
    <form action="{{ route('products.destroy', $item->product_id) }}" method="POST">
        class="w-100 m-0"
        onsubmit="return confirm('Yakin ingin menghapus produk {{ $item->product_name }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sw w-100">Hapus</button>
    </form>
</div>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="mb-3">
            <label for="product_name" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select class="form-control" id="category_id" name="category_id" require>
                <option value="">Pilih Kategori</option>
                @foreach ($category as $cat)
                    <option value="{{ $cat->category_id }}">{{ $cat->category_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="product_price" class="form-label">Harga Produk</label>
            <input type="number" class="form-control" id="product_price" name="product_price" required>
        </div>

        <div class="mb-3">
            <label for="product_stock" class="form-label">Stok Produk</label>
            <input type="number" class="form-control" id="product_stock" name="product_stock" required>
        </div>

        <div class="mb-3">
            <label for="product_image" class="form-label">Gambar Produk</label>
            <input type="file" class="form-control" id="product_image" name="product_image" required>
        </div>
    </div>
</form>