@extends('layout')

@section('contenu')

<div class="max-w-3xl mx-auto mt-10 bg-white shadow-xl rounded-2xl p-8">

    <h1 class="text-2xl font-bold mb-6">
        Participants - {{ $event->title }}
    </h1>

    @if($participants->isEmpty())
        <p class="text-gray-500">Aucun participant pour le moment.</p>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-3">Nom</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Date d'inscription</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participants as $registration)
                    <tr class="border-b">
                        <td class="p-3">{{ $registration->contact_name }}</td>
                        <td class="p-3">{{ $registration->contact_email }}</td>
                        <td class="p-3">{{ $registration->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>

@endsection