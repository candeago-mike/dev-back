@extends('layout')

@section('contenu')

<form action="{{ route('login') }}" method="POST" class="w-full m-auto max-w-md bg-white border border-gray-200 rounded-lg p-4">
    @csrf
    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" id="email" required class="w-full px-3 py-2 border rounded-md text-sm">
    </div>
    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
        <input type="password" name="password" id="password" required class="w-full px-3 py-2 border rounded-md text-sm">
    </div>
    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Se connecter</button>
</form>
@endsection
