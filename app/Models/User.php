<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Ramsey\Uuid\Uuid;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasUuids, HasRoles, SoftDeletes;

    protected $fillable = [
        "binusian_id",
        "major",
        "name",
        "picture_id",
        "messier_id",
        "username",
        "generation_code",
        "role_id",
        "is_active",
        "email",
        "password",
        "campus",
    ];

    protected $hidden = [
        "password",
    ];
}
