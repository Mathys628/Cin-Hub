@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <h1>Cinehub</h1>
@endsection

@push('scripts')
    <script>
        console.log('Script spécifique à la page d\'accueil');
    </script>
@endpush
