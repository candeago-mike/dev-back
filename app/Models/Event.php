<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $primaryKey = 'event_id';

    protected $fillable = [
        'organizer_id',
        'title',
        'description',
        'event_date',
        'location',
        'image_url',
        'visibility',
        'max_capacity',
        'status',
    ];



    public function user() {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function registrations()
{
    return $this->hasMany(Registration::class, 'event_id', 'event_id');
}
}
