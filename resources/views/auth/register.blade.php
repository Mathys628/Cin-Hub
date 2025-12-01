
<form method="POST" action="{{ route('register') }}">
@csrf

<!-- Prénom -->
<div>
    <label for="prenom">Prénom</label>
    <input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}" required autofocus>
    @error('prenom')
    <span class="text-red-500">{{ $message }}</span>
    @enderror
</div>

<!-- Nom -->
<div>
    <label for="nom">Nom</label>
    <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required>
    @error('nom')
    <span class="text-red-500">{{ $message }}</span>
    @enderror
</div>

<!-- Email -->
<div>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @error('email')
    <span class="text-red-500">{{ $message }}</span>
    @enderror
</div>

<!-- Mot de passe -->
<div>
    <label for="password">Mot de passe</label>
    <input id="password" type="password" name="password" required>
    @error('password')
    <span class="text-red-500">{{ $message }}</span>
    @enderror
</div>

<!-- Confirmation du mot de passe -->
<div>
    <label for="password_confirmation">Confirmer le mot de passe</label>
    <input id="password_confirmation" type="password" name="password_confirmation" required>
</div>

<button type="submit">S’inscrire</button>
</form>
