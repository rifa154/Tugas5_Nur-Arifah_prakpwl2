<!DOCTYPE html>
<html>
<head>
    <title>Bookshelf</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Data Buku</h2>

    <a href="{{ route('books.create') }}" class="btn btn-dark mb-3">
    Tambah Buku
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Cover</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Penerbit</th>
                <th>Kota</th>
                <th>Kode Rak</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($books as $book)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}"
                             width="80">
                    @else
                        Tidak Ada
                    @endif
                </td>

                <td>{{ $book->judul }}</td>
                <td>{{ $book->penulis }}</td>
                <td>{{ $book->tahun }}</td>
                <td>{{ $book->penerbit }}</td>
                <td>{{ $book->kota }}</td>
                <td>{{ $book->kode_rak }}</td>

                <td>

                    <a href="{{ route('books.edit',$book->id) }}"
                        class="btn btn-dark btn-sm">
                         Edit
                    </a>

                    <form action="{{ route('books.destroy',$book->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus data?')">
                            Hapus
                        </button>

                    </form>

                </td>
            </tr>

            @empty
            <tr>
                <td colspan="9" class="text-center">
                    Data Belum Ada
                </td>
            </tr>
            @endforelse

        </tbody>
    </table>

</div>

</body>
</html>