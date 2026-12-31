<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiLog extends Model
{
    protected $fillable = ['question', 'sources_matched', 'latency_ms', 'status', 'ip_address'];
}
