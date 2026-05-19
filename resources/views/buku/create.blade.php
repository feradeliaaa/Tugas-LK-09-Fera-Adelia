<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-10">

<div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h1 class="text-2xl font-bold text-center text-green-600 mb-6">
        Tambah Buku
    </h1>

  <form action="/buku" method="POST" enctype="multipart/form-data" class="space-y-4">

        <button class="w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600">
            Simpan
        </button>
    </form>
</div>

</body>
</html>