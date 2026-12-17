<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $guarded = [];
    public function source() { return $this->belongsTo(Ingredient::class, 'source_id'); }
    public function result() { return $this->belongsTo(Ingredient::class, 'result_id'); }
}
