<?php

namespace App\Models;
use App\Enums\ServiceType;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array
{
    return ['type' => ServiceType::class];
}
}
