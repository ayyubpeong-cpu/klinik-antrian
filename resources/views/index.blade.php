<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-black to-gray-700 py-16 text-white">
        <div class="max-w-5xl mx-auto px-6">

            <div class="bg-black/70 rounded-3xl shadow-2xl p-10 animate-pulse">
                <h1 class="text-4xl font-extrabold text-yellow-400 mb-6 glow">
                    Form Antrian Klinik AI
                </h1>

                @if(session('success'))
                    <div class="p-4 mb-4 bg-green-600 text-white rounded-lg glow">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 mb-4 bg-red-600 text-white rounded-lg glow">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('antrian.store') }}" class="space-y-4">
                    @csrf
                    <input type="text" name="dokter" placeholder="Nama Dokter" required
                        class="w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-yellow-400">
                    <input type="date" name="tanggal" required
                        class="w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-red-400">
                    <textarea name="keluhan" placeholder="Keluhan (min 10 karakter)" required
                        class="w-full p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400"></textarea>
                    <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 font-bold rounded-2xl hover:scale-105 transition glow-btn">
                        Daftar Antrian
                    </button>
                </form>

                <h2 class="text-3xl font-bold mt-10 mb-4">Daftar Antrian Anda</h2>
                <table class="w-full table-auto border-collapse border border-gray-300 text-black bg-white rounded-xl">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">No</th>
                            <th class="border px-4 py-2">Dokter</th>
                            <th class="border px-4 py-2">Tanggal</th>
                            <th class="border px-4 py-2">Keluhan</th>
                            <th class="border px-4 py-2">Nomor</th>
                            <th class="border px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antrians as $a)
                        <tr>
                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-2">{{ $a->dokter }}</td>
                            <td class="border px-4 py-2">{{ $a->tanggal }}</td>
                            <td class="border px-4 py-2">{{ $a->keluhan }}</td>
                            <td class="border px-4 py-2">{{ $a->nomor }}</td>
                            <td class="border px-4 py-2">{{ $a->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <style>
        .glow { text-shadow: 0 0 10px #fff, 0 0 20px #ff0000, 0 0 30px #ff0, 0 0 40px #f0f; }
        .glow-btn { box-shadow: 0 0 10px #fff, 0 0 20px #00f, 0 0 30px #f00; }
    </style>
</x-app-layout>