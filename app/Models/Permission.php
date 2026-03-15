<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $primary_key = "permission_id";

    protected $fillable = [
        "slug",
        "description",
    ];

    /**
     * Relazione molti a molti con Role
     */

    public function roles()
    {
        return $this->belongsToMany(Role::class, "permission_role", "permission_id", "role_id");
    }
}
