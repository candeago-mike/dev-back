<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif;">

    <h2>Vous êtes invité à un événement 🎉</h2>

    <p><strong>{{ $event->title }}</strong></p>

    <p>{{ $event->description }}</p>

    <p>Date : {{ $event->event_date }}</p>
    <p>Lieu : {{ $event->location }}</p>

    <br>


    <p>Pour vous inscrire, cliquez sur le lien ci-dessous :</p>
    <a href="{{ route('events.show', $event->event_id) }}" style="display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px;">
        Voir l'événement
</body>
</html>