@extends('layouts.app')

@section('title', 'Manage genres')

@section('content')
    <div class="crumb">Catalog <span aria-hidden="true">/</span> Genres</div>
    <div class="heading">
        <div>
            <h1>Genres</h1>
            <p>Organize the music library by genre.</p>
        </div>
        <span class="count">{{ $genres->total() }} {{ Str::plural('genre', $genres->total()) }}</span>
    </div>

    @if (session('success'))
        <div class="alert success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert error" role="alert">
            <strong>Please check the form:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="panel" aria-labelledby="add-genre-title">
        <div class="panel-head">
            <h2 id="add-genre-title">Add a genre</h2>
            <p>Genre names must be unique.</p>
        </div>
        <form class="create-form" method="POST" action="{{ route('genres.store') }}">
            @csrf
            <div class="field">
                <label for="name">Genre name</label>
                <input id="name" name="name" type="text" maxlength="100" value="{{ old('name') }}" placeholder="For example, Jazz" required autofocus>
            </div>
            <button class="button" type="submit">Add genre <span aria-hidden="true">＋</span></button>
        </form>
    </section>

    <section class="panel" aria-labelledby="genre-list-title">
        <div class="panel-head">
            <h2 id="genre-list-title">All genres</h2>
            <p>Update names or remove genres from the catalog.</p>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">ID</th><th scope="col">Genre</th><th scope="col" style="text-align:right">Actions</th></tr></thead>
                <tbody>
                @forelse ($genres as $genre)
                    <tr>
                        <td>#{{ $genre->id }}</td>
                        <td><span class="genre-pill">{{ $genre->name }}</span></td>
                        <td>
                            <div class="actions">
                                <form class="edit-form" method="POST" action="{{ route('genres.update', $genre) }}">
                                    @csrf
                                    @method('PUT')
                                    <label class="sr-only" for="genre-{{ $genre->id }}">Edit {{ $genre->name }}</label>
                                    <input id="genre-{{ $genre->id }}" name="name" type="text" maxlength="100" value="{{ $genre->name }}" required>
                                    <button class="small-button" type="submit">Save</button>
                                </form>
                                <form method="POST" action="{{ route('genres.destroy', $genre) }}" onsubmit="return confirm('Delete this genre?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="small-button danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3"><div class="empty">No genres yet. Add your first genre above.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($genres->hasPages())
            <div class="pagination">{{ $genres->links() }}</div>
        @endif
    </section>
    <p class="footer-note">Changes are saved to the MySQL genres table.</p>
@endsection
