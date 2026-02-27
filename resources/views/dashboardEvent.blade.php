@extends('layout')

@section('contenu')

<h1>Voici vos événements</h1>

@foreach($events as $event)
    <div class="bg-white shadow-md rounded-lg p-4 mb-4">
        <div class="flex items-center space-x-4 justify-between">
            <div>
        <h2 class="text-xl font-bold">{{ $event->title }}</h2>
        <p>{{ $event->description }}</p>
        <p>Date: {{ $event->event_date }}</p>
        <p>Lieu: {{ $event->location }}</p>
        <p>Status: <strong>{{ $event->status }}</strong></p>
        </div>
        <img src="{{ asset('storage/' . $event->image_url) }}" alt="{{ $event->title }}" class="max-h-32 mt-4  w-[50%] object-cover rounded-lg">
        </div>
        @if($event->status === 'DRAFT')
            <form action="{{ route('events.publish', $event->event_id) }}" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Publier
                </button>
            </form>
        @elseif($event->status === 'PUBLISHED')
            <form action="{{ route('events.cancel', $event->event_id) }}" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Annuler la publication
                </button>
            </form>
        @endif
        @if($event->status !== 'CANCELED')
    <a href="{{ route('events.edit', $event->event_id) }}"
       class="inline-block mt-3 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Éditer
    </a>
@if($event->visibility === 'PRIVATE')
    <a href="{{ route('events.invite.form', $event->event_id) }}"
       class="inline-block mt-3 bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
        Inviter
    </a>
@endif
    <a href="{{ route('events.participants', $event->event_id) }}"
   class="inline-block mt-3 bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
    Voir les participants
</a>
@endif
    </div>
@endforeach

@endsection