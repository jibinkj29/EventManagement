<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'event_date',
        'event_time',
        'location',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function participants()
{
    return $this->hasMany(Participant::class);
}
}