@extends('layout')

@section('contenu')

<div class="grid gap-4 grid-cols-1">
@foreach($events as $event)
    <a href="{{ route('events.show', $event->event_id) }}" class="w-full bg-white border border-gray-200 rounded-lg p-3 flex gap-3 items-start hover:shadow-md transition no-underline text-inherit">
        @if(!empty($event->image_url))
            <img src="{{ asset('storage/' . $event->image_url) }}" alt="{{ $event->title }}" class="w-[140px] h-[140px] object-cover rounded-md flex-shrink-0">
        @endif

        <div class="flex-1">
            <h3 class="text-lg font-semibold mb-1">{{ $event->title }}</h3>

            <div class="text-sm text-gray-600 mb-2">
                <strong>Date:</strong>
                {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y H:i') }}
                &nbsp;•&nbsp;
                <strong>Lieu:</strong> {{ $event->location ?? '—' }}
            </div>


            <div class="flex gap-2 flex-wrap text-sm">
                <!-- <span class="bg-slate-100 text-slate-800 px-2 py-1 rounded-md">
                    Visibilité: {{ ucfirst($event->visibility ?? 'public') }}
                </span> -->

                <span class="bg-slate-100 text-slate-800 px-2 py-1 rounded-md">
                    Capacité: {{ $event->max_capacity ?? '—' }}
                </span>
<!-- 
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
                <span class="{{ $statusBgClass }} {{ $statusTextClass }} px-2 py-1 rounded-md font-semibold">
                    {{ ucfirst($status) }}
                </span> -->
            </div>
        </div>
    </a>
@endforeach
</div>

@if($events instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
    <div class="mt-4 flex justify-center">
        {{ $events->onEachSide(1)->links() }}
    </div>
@elseif($events instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-4 flex justify-center">
        {{ $events->links() }}
    </div>
@endif








































<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">



        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Finishhhh
        </h2>

        <p class="text-gray-600 mb-6">
            Aller c'est vrmt la derniere modal, j'ai enlevé la croix pour que tu sois obligé d'aller supprimer le code dans le fichier bizzz
        </p>
    </div>
</div>

<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 ">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            BIMMMMMMM
        </h2>

        <p class="text-gray-600 mb-6">
            Ta trop cru que j'allais te laisser tranquille hein
        </p>
    </div>
</div>

<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Finittttttt
        </h2>

        <p class="text-gray-600 mb-6">
            Aller je te laisse tranquille cheffe la bise <3
        </p>
    </div>
</div>

<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            HAHAAAAAA
        </h2>

        <p class="text-gray-600 mb-6">
            Ta cru que ça bugais vrmt hein trop la looseeeeeeeeeee
        </p>
    </div>
</div>
<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Pense bête :
        </h2>

        <p class="text-gray-600 mb-6">
            Oublie pas de supprimer toutes les modals dans le fichiers index.blade.php 
        </p>
    </div>
</div>
<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Pense bête :
        </h2>

        <p class="text-gray-600 mb-6">
            Oublie pas de supprimer toutes les modals dans le fichiers index.blade.php 
        </p>
    </div>
</div>
<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Pense bête :
        </h2>

        <p class="text-gray-600 mb-6">
            Oublie pas de supprimer toutes les modals dans le fichiers index.blade.php 
        </p>
    </div>
</div>
<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            ROOOOOOH
        </h2>

        <p class="text-gray-600 mb-6">
            Encore une modal c'est fou ça 
        </p>
    </div>
</div>

<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            ALLEZ LOUUUU !
        </h2>

        <p class="text-gray-600 mb-6">
            Aller courage pour la suite et change moi ce css qui est vraiment pas ouf
        </p>
    </div>
</div>

<div class="fixed inset-0 z-50 flex items-center justify-center">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            ✨ C'EST UNE BLAGUE CALME TOI ✨
        </h2>

        <p class="text-gray-600 mb-6">
            Tu le mérites tout beaucoup, ta bien travaillé pour ton dossier d'inscription et sur ton stage tu peux être fière de toi ! 
        </p>
    </div>
</div>


<div class="fixed inset-0 z-50 flex items-center justify-center ">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            ✨ C'EST UNE BLAGUE CALME TOI ✨
        </h2>

        <p class="text-gray-600 mb-6">
            Ne culpabilise pas 
        </p>
    </div>
</div>

<!-- Overlay -->
<div class="fixed inset-0 z-50 flex items-center justify-center ">

    <!-- Modal -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 
                transform transition-all duration-300 scale-100">

        <!-- Bouton fermer -->
        <button 
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl"
            onclick="this.closest('.fixed').remove()">
            &times;
        </button>

        <!-- Contenu -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            ✨ Bienvenue sur le site de ouf ✨
        </h2>

        <p class="text-gray-600 mb-6">
            Bienvenue ! Voici la magnifique création entièrement réalisé par Mike Candeago le gros bg, pas du tout du tout Lou Bourgain (c'est marrant si on enlève le "G" de Bourgain, ça fait "Bourain", c'est rigolo), mais du coup c'est pas du tout elle qui a codé ce site pas du tout du tout elle a juste récupérer mon archive avec tous le code déjà ecrit elle a peut-être fait le css a la limite mais c'est tout quoi. D'ailleurs je trouve ça un peu irrespecteux de sa part de juste me demander l'archive de mon site en sachant qu'elle va jamais me rendre l'appareil mais bon c'est la vie...
        </p>
    </div>
</div>

@endsection
