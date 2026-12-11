<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-extrabold mb-4">Buat layanan baru</h1>
        <form method="POST" action="{{ route('artist.services.store') }}" enctype="multipart/form-data" class="o-card p-6">
            @csrf
            @include('artist.services._form')
        </form>
    </div>
</x-app-layout>
