@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Mon Profil</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Nom :</strong> {{ $user->name }}</li>
            <li class="list-group-item"><strong>Email :</strong> {{ $user->email }}</li>
        </ul>

        <a href="{{ route('profil.edit') }}" class="btn btn-primary">Modifier mon profil</a>

        <form action="{{ route('profil.destroy') }}" method="POST" class="mt-3">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Supprimer le compte ?')">
                Supprimer mon compte
            </button>
        </form>
    </div>
@endsection
