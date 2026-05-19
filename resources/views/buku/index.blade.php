<!DOCTYPE html>
<html>
<head>
    <title>Data Buku Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-10">

<div class="max-w-6xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">
        Data Buku Digital
    </h1>

    <a href="/buku/create"
       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
       + Tambah Buku
    </a>

    <table class="w-full mt-6 border-collapse">
        <thead>
            <tr class="bg-blue-500 text-white">
                <th class="p-3">Cover</th>
                <th class="p-3">Judul</th>
                <th class="p-3">Penulis</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Aksi</th>

            </tr>
        </thead>

        <tbody>
            @foreach($buku as $item)
            <tr class="border-b hover:bg-gray-100">
                <td class="p-3">
    @if($item->cover_buku)
        <img src="{{ asset('covers/'.$item->cover_buku) }}"
             class="w-20 h-28 object-cover rounded">
    @endif
</td>
                <td class="p-3">{{ $item->judul_buku }}</td>
                <td class="p-3">{{ $item->penulis }}</td>
                <td class="p-3">{{ $item->kategori }}</td>
                <td class="p-3 flex gap-2">
                    <a href="/buku/{{ $item->id }}/edit"
                       class="bg-yellow-500 text-white px-3 py-1 rounded">
                       Edit
                    </a>

                    <form action="/buku/{{ $item->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>