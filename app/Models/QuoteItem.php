<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteItem extends Model
{
    protected $fillable = ['quote_id','name','unit','qty','hours','unit_price_cents','sort_order'];

    public function quote() { return $this->belongsTo(Quote::class); }
}
