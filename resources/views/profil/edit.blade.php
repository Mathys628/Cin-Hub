@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Modifier mon profil</h1>

        <form action="{{ route('profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-primary">Enregistrer</button>
        </form>

        <hr>

        <h2>Modifier mon mot de passe</h2>

        <form action="{{ route('profil.password.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label>Mot de passe actuel</label>
                <input type="password" name="current_password" class="form-control">
                @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Nouveau mot de passe</label>
                <input type="password" name="password" class="form-control">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button class="btn btn-warning">Changer le mot de passe</button>
        </form>
    </div>
@endsection
