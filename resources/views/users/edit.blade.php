<x-app-layout>
    <h1 class="h3 mb-4">Edit User</h1>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')
                @include('users.partials.form', ['user' => $user])
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>
