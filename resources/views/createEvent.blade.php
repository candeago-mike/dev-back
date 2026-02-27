@extends('layout')

@section('contenu')

<div class="max-w-2xl mx-auto mt-10 bg-white shadow-xl rounded-2xl p-8">

    <h1 class="text-3xl font-bold mb-8 text-gray-800 border-b pb-4">
        {{ isset($event) ? 'Modifier un événement' : 'Créer un événement' }}
    </h1>

    <form action="{{ isset($event) 
            ? route('events.update', $event->event_id) 
            : route('events.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @if(isset($event))
            @method('PUT')
        @endif

        {{-- Titre --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Titre
            </label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $event->title ?? '') }}"
                   required
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        {{-- Description --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Description
            </label>
            <textarea name="description"
                      rows="4"
                      required
                      class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('description', $event->description ?? '') }}</textarea>
        </div>

        {{-- Date --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Date de l'événement
            </label>
            <input type="date"
                   name="event_date"
                   value="{{ old('event_date', isset($event) ? \Carbon\Carbon::parse($event->event_date)->format('Y-m-d') : '') }}"
                   required
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        {{-- Lieu --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Lieu
            </label>
            <input type="text"
                   name="location"
                   value="{{ old('location', $event->location ?? '') }}"
                   required
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        {{-- Image --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Image
            </label>

            @if(isset($event) && $event->image)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $event->image) }}"
                         class="w-full h-48 object-cover rounded-xl">
                </div>
            @endif

            <input type="file"
                   name="image"
                   accept="image/*"
                   class="w-full">
        </div>

        {{-- Visibilité --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Visibilité
            </label>
            <select name="visibility"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="PUBLIC"
                    {{ (old('visibility', $event->visibility ?? '') === 'PUBLIC') ? 'selected' : '' }}>
                    Public
                </option>
                <option value="PRIVATE"
                    {{ (old('visibility', $event->visibility ?? '') === 'PRIVATE') ? 'selected' : '' }}>
                    Privé
                </option>
            </select>
        </div>

        {{-- Capacité max --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Capacité maximale (optionnel)
            </label>
            <input type="number"
                   name="max_capacity"
                   min="1"
                   value="{{ old('max_capacity', $event->max_capacity ?? '') }}"
                   class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>

        {{-- Bouton --}}
        <div class="pt-4">
            <button type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 transition duration-200">
                {{ isset($event) ? 'Mettre à jour' : 'Créer l\'événement' }}
            </button>
        </div>

    </form>
</div>

@endsection