<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_kamar" class="form-label">Nama Kamar</label>
        <input type="text" id="nama_kamar" name="nama_kamar"
               value="{{ old('nama_kamar', $kamar->nama_kamar) }}"
               class="form-control @error('nama_kamar') is-invalid @enderror">
        @error('nama_kamar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori_kamar_id" class="form-label">Kategori</label>
        <select id="kategori_kamar_id" name="kategori_kamar_id"
                class="form-select @error('kategori_kamar_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_kamar_id', $kamar->kategori_kamar_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_kamar_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga_bulanan" class="form-label">Harga / Bulan</label>
        <input type="number" id="harga_bulanan" name="harga_bulanan" min="0"
               value="{{ old('harga_bulanan', $kamar->harga_bulanan) }}"
               class="form-control @error('harga_bulanan') is-invalid @enderror">
        @error('harga_bulanan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $kamar->stok) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="foto" class="form-label fw-semibold" style="color: #801b44;">Foto Kamar</label>
        <input type="file" name="foto" id="foto" class="form-control" accept="image/*" style="border-color: #e5c67a;">
        @error('foto')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        @if (!empty($kamar->foto) && file_exists(public_path('assetsAdmin/img/' . $kamar->foto)))
            <div class="mt-2">
                <img src="{{ asset('assetsAdmin/images/' . $kamar->foto) }}" alt="Foto Kamar" style="max-height: 120px; border-radius: 8px;">
            </div>
        @endif
    </div>
</div>