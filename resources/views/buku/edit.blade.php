<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-10">

<div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h1 class="text-2xl font-bold text-center text-yellow-600 mb-6">
        Edit Buku
    </h1>

    <form action="/buku/{{ $buku->id }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="judul_buku"
            value="{{ $buku->judul_buku }}"
            class="w-full border p-3 rounded-lg">

        <input type="text" name="penulis"
            value="{{ $buku->penulis }}"
            class="w-full border p-3 rounded-lg">

        <input type="text" name="penerbit"
            value="{{ $buku->penerbit }}"
            class="w-full border p-3 rounded-lg">

        <input type="number" name="tahun_terbit"
            value="{{ $buku->tahun_terbit }}"
            class="w-full border p-3 rounded-lg">

        <input type="text" name="kategori"
            value="{{ $buku->kategori }}"
            class="w-full border p-3 rounded-lg">

        <textarea name="deskripsi"
            class="w-full border p-3 rounded-lg">{{ $buku->deskripsi }}</textarea>

        <input type="file" name="cover_buku"
class="w-full border p-3 rounded-lg">

        <button class="w-full bg-yellow-500 text-white py-3 rounded-lg hover:bg-yellow-600">
            Update
        </button>
    </form>
</div>

</body>
</html>