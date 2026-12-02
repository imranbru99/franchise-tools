<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseUnit extends Model
{
    protected $table = 'franchise_units';

    protected $fillable = ['unit', 'owner', 'fee', 'last_audit'];

    protected $casts = ['fee' => 'decimal:2', 'last_audit' => 'date'];
}
