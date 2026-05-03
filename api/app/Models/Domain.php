<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    public function contents() 
    {
        return $this->hasMany(DomainContent::class);
    }
}
