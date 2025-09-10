<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Generation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "code",
    ];
    protected $primaryKey = "code";
    protected $keyType = "string";
    public $incrementing = false;

    public function users()
    {
        return $this->hasMany(
            User::class,
            "generation_code",
            "code"
        )
            ->select(["generation_code", "username"]);
    }
}
