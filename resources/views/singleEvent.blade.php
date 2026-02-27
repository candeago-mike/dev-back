@extends('layout')

@section('contenu')
<div class="grid gap-4 grid-cols-1">
    <div class="w-full bg-white border border-gray-200 rounded-lg p-4 flex flex-col md:flex-row gap-4 items-start">
        {{-- Details column --}}
        <div class="flex-1 order-1 md:order-1">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-xl font-semibold">{{ $event->title }}</h3>

                @php
                    $status = strtolower($event->status ?? 'unknown');
                    if ($status === 'cancelled') {
                        $statusBgClass = 'bg-red-100';
                        $statusTextClass = 'text-red-800';
                    } elseif ($status === 'scheduled') {
                        $statusBgClass = 'bg-green-100';
                        $statusTextClass = 'text-green-800';
                    } else {
                        $statusBgClass = 'bg-yellow-100';
                        $statusTextClass = 'text-yellow-800';
                    }
                @endphp
                <span class="{{ $statusBgClass }} {{ $statusTextClass }} px-3 py-1 rounded-md font-semibold text-sm">
                    {{ ucfirst($status) }}
                </span>
            </div>

            <div class="mt-2 text-sm text-gray-600 flex flex-wrap gap-4">
                <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y H:i') }}</div>
                <div><strong>Lieu:</strong> {{ $event->location ?? '—' }}</div>
                <div class="hidden md:inline"><strong>Visibilité:</strong> {{ ucfirst($event->visibility ?? 'public') }}</div>
                <div class="hidden md:inline"><strong>Capacité:</strong> {{ $event->max_capacity ?? '—' }}</div>
            </div>

            <p class="text-sm text-gray-700 leading-relaxed mt-3">
                {{ $event->description ?? 'Pas de description' }}
            </p>

            {{-- Meta for small screens --}}
            <div class="mt-3 md:hidden flex gap-2 text-sm">
                <span class="bg-slate-100 text-slate-800 px-2 py-1 rounded-md">Visibilité: {{ ucfirst($event->visibility ?? 'public') }}</span>
                <span class="bg-slate-100 text-slate-800 px-2 py-1 rounded-md">Capacité: {{ $event->max_capacity ?? '—' }}</span>
            </div>
        </div>

        {{-- Image column --}}
        @if(!empty($event->image_url))
            <div class="w-full md:w-[180px] flex-shrink-0 order-2 md:order-2">
                <img src="{{ asset('storage/' . $event->image_url) }}" alt="{{ $event->title }}" class="w-full h-[180px] object-cover rounded-md border border-gray-100">
            </div>
        @endif
    </div>
@if ($errors->any())
    <div class="text-red-600 mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="text-green-600 mb-4">
        {{ session('success') }}
    </div>
@endif

    <form action="{{ route('inscription') }}" method="POST" class="w-full max-w-md bg-white border border-gray-200 rounded-lg p-4">
        @csrf
        <input type="hidden" name="event_id" value="{{ $event->event_id }}">

        <h4 class="text-lg font-semibold mb-4">Inscription à l'événement</h4>
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
            <input type="text" id="name" name="name" class="w-full px-3 py-2 border rounded-md text-sm" required>
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" id="email" name="email" class="w-full px-3 py-2 border rounded-md text-sm" required>
        </div>
        <div class="mb-4">
            <label for="dietary_notes" class="block text-sm font-medium text-gray-700 mb-1">Restriction alimentaire</label>
            <input type="text" id="dietary_notes" name="dietary_notes" class="w-full px-3 py-2 border rounded-md text-sm">
        </div>
        <div class="mb-4">
            <label for="accompagnant" class="block text-sm font-medium text-gray-700 mb-1">Accompagnant (+1)</label>
            <input type="text" id="accompagnant" name="accompagnant" class="w-full px-3 py-2 border rounded-md text-sm">
        </div>
        <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">S'inscrire</button>
    </form>
</div>
@endsection