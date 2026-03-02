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









































@endsection
