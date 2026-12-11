<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-extrabold mb-4">Edit layanan</h1>
        <form method="POST" action="{{ route('artist.services.update', $service) }}" enctype="multipart/form-data" class="o-card p-6">
            @csrf @method('PUT')
            @include('artist.services._form', ['service' => $service])
        </form>
    </div>
</x-app-layout>
