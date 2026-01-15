<x-app-layout>
<div class="max-w-4xl mx-auto p-6 bg-gray-900 text-white rounded-lg shadow-lg">
    <h1 class="text-3xl font-bold mb-6 text-center text-yellow-400">Ambil Antrian</h1>

    <form action="{{ route('antrian.store') }}" method="POST" class="text-center">
        @csrf
        <button type="submit"
            class="bg-blue-500 text-white px-6 py-3 rounded-xl font-bold text-lg hover:bg-blue-600 transition transform hover:scale-105 duration-300">
            Ambil Nomor Antrian
        </button>
    </form>

    @if(session('nomor'))
        <div class="mt-8 text-center">
            <p class="text-6xl font-extrabold text-green-400 animate-bounce" id="nomorAntrian">
                {{ session('nomor') }}
            </p>

            <!-- Audio efek -->
            <audio id="bellAudio" src="{{ asset('sounds/bell-notification-337658.mp3') }}"></audio>
        </div>
    @endif
</div>

<script>
    const bell = document.getElementById('bellAudio');
    if (bell) {
        setTimeout(() => {
            bell.play().catch(err => console.log('Audio play error:', err));
        }, 200);
    }
</script>
</x-app-layout>
