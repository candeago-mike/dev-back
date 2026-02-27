<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;
    protected $primaryKey = 'registration_id';

    protected $fillable = [
        'event_id',
        'registration_id',
        'contact_name',
        'contact_email',
        'status',
        'unsubscribe_token',
    ];

    public function event() : \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }
    public function user()
{
    return $this->belongsTo(User::class);
}
}
