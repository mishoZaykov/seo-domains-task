<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DomainContent extends Model
{
    protected $fillable = ['domain_id', 'user_id', 'content_text'];
}
