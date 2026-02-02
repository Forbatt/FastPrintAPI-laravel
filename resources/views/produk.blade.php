<!DOCTYPE html>
<html>
<head>
    <title>Tes Junior Programmer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo.jpg') }}" type="image/jpg">
</head>
<body class="bg-light p-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Produk</h4>
            <div>
                <a href="{{ route('produk.create') }}" class="btn btn-success fw-bold me-2">➕ Tambah Produk</a>
                <a href="{{ url('/import-data') }}" class="btn btn-warning fw-bold">🔄 Sync API</a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th> </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>{{ $p->id_produk }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $p->status->nama_status == 'bisa dijual' ? 'success' : 'danger' }}">
                                {{ $p->status->nama_status ?? '-' }}
                            </span>
                        </td>

                        <td class="text-nowrap">
                            <div class="d-flex gap-1"> <a href="{{ route('produk.edit', $p->id_produk) }}" class="btn btn-sm btn-primary">Edit</a>
                                
                                <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" class="d-inline" 
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus produk {{ $p->nama_produk }} dengan kategori {{ $p->kategori->nama_kategori ?? 'Tanpa Kategori' }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="d-flex justify-content-center mt-3">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</body>
</html>