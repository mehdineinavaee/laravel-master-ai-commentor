<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermissionRole extends Pivot
{
    use SoftDeletes;

    protected $table = "permission_role";

    protected $fillable = [
        "permission_id",
        "role_id",
    ];

    protected $dates = ['deleted_at'];
}
