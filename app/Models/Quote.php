<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'client_id','title','briefing','product_type','urgency','status','currency',
        'hour_rate','markup_bps','discount_cents','subtotal_cents','taxes_cents','total_cents',
        'timeline_days','scope','deliverables','assumptions','questions_to_confirm'
    ];

    protected $casts = [
        'scope' => 'array',
        'deliverables' => 'array',
        'assumptions' => 'array',
        'questions_to_confirm' => 'array',
    ];

    public function client() { return $this->belongsTo(Client::class); }
    public function items() { return $this->hasMany(QuoteItem::class)->orderBy('sort_order'); }
}
