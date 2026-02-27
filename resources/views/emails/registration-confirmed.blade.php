<h2>Inscription confirmée</h2>

<p>Bonjour {{ $name }},</p>

<p>Votre inscription à l'événement est confirmée.</p>
<a href="http://localhost:8000/events/{{ $event_id }}"> Voir les détails de l'événement</a>

<a href="{{ url('/unsubscribe/'.$token) }}">
    Se désinscrire de l'événement
</a>

<p>À bientôt !</p>
