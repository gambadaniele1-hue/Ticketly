<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Permission;

class Role extends Model
{
    use HasFactory;

    protected $primary_key = "role_id";
    protected $fillable = [
        "name",
    ];

    /**
     * Relazione molti a molti con PErmissions
     */

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, "permission_role", "role_id", "permission_id");
    }
}
