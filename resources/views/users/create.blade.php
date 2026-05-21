<x-app-layout>
    <h1 class="h3 mb-4">Tambah User</h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                @include('users.partials.form', ['user' => null])
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>
