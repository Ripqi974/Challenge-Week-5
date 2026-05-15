<form action="{{ route('products.update', $item->product_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') <div class="modal-body">
        <div class="mb-3">
            <label for="product_name" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" name="product_name" value="{{ $item->product_name }}" required>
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
            <input type="number" class="form-control" name="product_price" value="{{ $item->product_price }}" required>
        </div>

        <div class="mb-3">
            <label for="product_stock" class="form-label">Stok Produk</label>
            <input type="number" class="form-control" name="product_stock" value="{{ $item->product_stock }}" required>
        </div>

        <div class="mb-3">
            <label for="product_price" class="form-label">Ganti gambar Produk (Optional)</label>
            <div class="mb-2">
                <img src="{{ asset('storage/' . $item->product_image) }}" alt="Current Image" class="img-thumbnail" style="width: 100px;">
            </div>
            <input type="file" class="form-control" name="product_image">
            <small class="text-muted">Biarkan kosong jika tidak ingin menggantikan gambar. </small>
        </div>

    </div>
</form>