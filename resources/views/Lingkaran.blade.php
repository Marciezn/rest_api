<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Luas Lingkaran</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gradient-to-br from-indigo-200 to-indigo-400 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-lg">
    <h1 class="text-3xl font-bold text-indigo-700 mb-5 text-center">Luas Lingkaran API</h1>
    <p class="text-gray-600 mb-6 text-center">Masukkan jari-jari lalu API akan menghitung luas lingkaran.</p>

    <div>
        <label class="text-sm font-semibold text-gray-700">Jari-jari</label>
        <input id="jari" type="number" placeholder="contoh: 10"
               class="w-full mt-2 rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <button onclick="hitung()"
            class="w-full mt-5 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
        Hitung Luas
    </button>

    <div id="hasil"
         class="mt-6 p-4 bg-gray-100 rounded-xl text-center text-gray-700 font-semibold hidden"></div>
</div>

<script>
    async function hitung() {

        let r = document.getElementById("jari").value;

        const res = await fetch("/api/lingkaran", {
            method: "POST",
            headers: { 
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ jari: r })
        });

        const data = await res.json();

        let box = document.getElementById("hasil");

        if (data["Luas Lingkaran"]) {
            box.innerHTML = "Luas Lingkaran: <b>" + data["Luas Lingkaran"] + "</b>";
        } else {
            box.innerHTML = "<span class='text-red-500'>Error menghitung luas!</span>";
        }

        box.classList.remove("hidden");
    }
</script>

</body>
</html>
