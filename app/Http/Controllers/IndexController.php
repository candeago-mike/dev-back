<?php

namespace App\Http\Controllers;

use App\Mail\EventInvitation;
use App\Mail\RegistrationConfirmed;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class IndexController extends Controller
{
    public function index()
    {
$events = Event::where('visibility', 'PUBLIC')
    ->where('status', 'PUBLISHED')
    ->paginate(10);
        return view('index', compact('events'));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('singleEvent', compact('event'));
    }

    public function desincription($id_user,$id_event){
        return view('desincription', compact('id_user','id_event'));
    }
    public function createEvent(){
        return view('createEvent');
    }

public function unsubscribe($token)
{
    $registration = Registration::where('unsubscribe_token', $token)->firstOrFail();

    $registration->status = 'CANCELED';
    $registration->save();

    return view('unsubscribe-success');
}

    public function inscription(Request $request){
        //récupération de tous les invités 
        $guests = Guest::all();

        //j'ai validate la moitié des trucs mais trql 
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dietary_notes' => 'nullable|string|max:500',
        ]);

        //Création de Guest et Registration
        Guest::create([
            'full_name' => $validated['name'],
            'dietary_notes' => $validated['dietary_notes'],
            'registration_id' => $guests->count() + 1,
            'is_primary' => 1,
        ]);

        $registration = Registration::create([
            'registration_id' => $guests->count() + 1,
            'event_id' => $request->input('event_id'),
            'contact_name' => $validated['name'],
            'contact_email' => $request->input('email'),
            'status' => 'CONFIRMED',
            'unsubscribe_token' => Str::uuid(),
        ]);

        Mail::to($request->input('email'))
    ->send(new RegistrationConfirmed($validated['name'],$request->input('event_id'),$guests->count() + 1,$registration->unsubscribe_token));

        //si y'a un truc dans l'accompagnant alors on l'ajoute il va pas rester tout seul ce gros looser 
        if ($request->input('accompagnant')) {
            Guest::create([
                'full_name' => $request->input('accompagnant'),
                'dietary_notes' => null,
                'registration_id' => $guests->count() + 2,
                'is_primary' => 0,
                'invited_by_id' => $guests->count() + 1,
            ]);
        }
        //on revient a la page où on s'inscrit 
        return redirect()->back()->with('success', 'Inscription réussie');

        }
    public function dashboardEvent(){
        $events = Event::where('organizer_id', Auth::id())->get();
        return view('dashboardEvent', compact('events'));
    }

    public function publish(Event $event)
    {
    // Sécurité : seul le créateur peut publier
    if ($event->organizer_id !== auth()->id()) {
        abort(403);
    }

    $event->status = 'PUBLISHED';
    $event->save();

    return back()->with('success', 'Événement publié avec succès.');
    }
    public function cancel(Event $event)
    {
    // Sécurité : seul le créateur peut publier
    if ($event->organizer_id !== auth()->id()) {
        abort(403);
    }

    $event->status = 'CANCELLED';
    $event->save();

    return back()->with('success', 'Événement annulé avec succès.');
    }
public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'event_date' => 'required|date',
        'location' => 'required|string',
        'visibility' => 'required|in:PUBLIC,PRIVATE',
        'max_capacity' => 'nullable|integer|min:1',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->except('image');
    $data['organizer_id'] = auth()->id();
    $data['status'] = 'DRAFT';

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('events', 'public');
        $data['image_url'] = $path;
    }

    Event::create($data);

    return redirect()->route('dashboardEvent')
                     ->with('success', 'Événement créé avec succès');
}

public function edit(Event $event)
{
    // sécurité : vérifier que l'utilisateur est le propriétaire
    if ($event->organizer_id !== auth()->id()) {
        abort(403);
    }

    return view('edit', compact('event'));
}

public function update(Request $request, Event $event)
{
    if ($event->organizer_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'event_date' => 'required|date',
        'location' => 'required|string',
        'visibility' => 'required|in:PUBLIC,PRIVATE',
        'max_capacity' => 'nullable|integer|min:1',
        'image' => 'nullable|image'
    ]);

    $event->update($request->except('image'));

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('events', 'public');
        $event->update(['image' => $path]);
    }

    return redirect()->route('dashboardEvent')
                     ->with('success', 'Événement mis à jour avec succès');
}

public function participants(Event $event)
{
    // sécurité : seul le propriétaire peut voir la liste
    // if ($event->organizer_id !== auth()->id()) {
    //     abort(403);
    // }

    $participants = $event->registrations()->with('user')->get();

    return view('participants', compact('event', 'participants'));
}

    public function logout()
    {
        Auth::logout();
        return redirect()->route('index');
    }

    public function showInviteForm(Event $event)
{
    return view('invite', compact('event'));
}

public function sendInvites(Request $request, Event $event)
{
    if ($event->organizer_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'emails' => 'required|string'
    ]);

    $emails = explode(',', $request->emails);

    foreach ($emails as $email) {
        $email = trim($email);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($email)->send(new EventInvitation($event));
        }
    }

    return back()->with('success', 'Invitations envoyées avec succès !');
}
}
