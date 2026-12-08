<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'done',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function scopeCurrentUser($query)
    {
        return $query->where('user_id', auth()->id());
    }

    public function toggleDone()
    {
        $this->done = !$this->done;
        $this->save();
    }
}
