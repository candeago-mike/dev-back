@extends('layout')

@section('contenu')

<div class="max-w-xl mx-auto mt-10 bg-white shadow-xl rounded-2xl p-8">

    <h1 class="text-2xl font-bold mb-6">
        Inviter des participants - {{ $event->title }}
    </h1>

    @if(session('success'))
        <div class="mb-4 text-green-600 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('events.invite.send', $event->event_id) }}" method="POST">
        @csrf

        <label class="block font-medium mb-2">
            Emails (séparés par des virgules)
        </label>

        <textarea name="emails"
                  rows="4"
                  required
                  class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none"
                  placeholder="exemple@mail.com, autre@mail.com"></textarea>

        <button type="submit"
                class="mt-4 w-full bg-yellow-500 text-white py-3 rounded-xl font-semibold hover:bg-yellow-600">
            Envoyer les invitations
        </button>

    </form>

</div>

@endsection