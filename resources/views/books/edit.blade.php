<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Buku</h2>

    <form action="{{ route('books.update',$book->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text"
                   name="judul"
                   value="{{ $book->judul }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Penulis</label>
            <input type="text"
                   name="penulis"
                   value="{{ $book->penulis }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Tahun</label>
            <input type="number"
                   name="tahun"
                   value="{{ $book->tahun }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text"
                   name="penerbit"
                   value="{{ $book->penerbit }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Kota</label>
            <input type="text"
                   name="kota"
                   value="{{ $book->kota }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Kode Rak</label>
            <input type="text"
                   name="kode_rak"
                   value="{{ $book->kode_rak }}"
                   class="form-control">
        </div>

        <div class="mb-3">

            <label>Cover Lama</label>
            <br>

            @if($book->cover)
                <img src="{{ asset('storage/'.$book->cover) }}"
                     width="100">
            @endif

        </div>

        <div class="mb-3">
            <label>Ganti Cover</label>

            <input type="file"
                   name="cover"
                   class="form-control">
        </div>

        <button type="submit"
                class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>