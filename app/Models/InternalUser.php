<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternalUser extends Model
{
    use HasUuids;

    protected $fillable = [
        'id',
        'user_id',
        'internal_role_id'
    ];

    public function user() {
        return $this->belongsTo(User::class)->select(["id", "username", "name"]);
    }

    public function internal_role() {
        return $this->belongsTo(InternalRole::class)->select(["id", "name"]);
    }
}
