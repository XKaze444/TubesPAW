<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cat extends Model
{
protected $guarded = ['id'];

protected function casts(): array
{
    return ['birth_date' => 'date'];
}

public function user()    { return $this->belongsTo(User::class); }
public function tickets() { return $this->hasMany(Ticket::class); }
}
