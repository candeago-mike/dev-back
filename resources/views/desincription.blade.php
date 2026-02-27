@extends('layout')

@section('contenu')

{{ $id_user }}
{{ $id_event }}
<h1 class="text-2xl font-bold mb-4">On se désincrit ici !</h1>
    <form action="{{ route('desincrire') }}" method="POST" class="w-full max-w-md bg-white border border-gray-200 rounded-lg p-4">
        @csrf
        <input type="hidden" name="event_id" value="{{ $id_event }}">
        <input type="hidden" name="user_id" value="{{ $id_user }}">
        <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Se desincrire</button>
    </form>
@endsection
