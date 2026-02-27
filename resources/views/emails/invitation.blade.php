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

    <p>Connectez-vous pour participer !</p>

</body>
</html>