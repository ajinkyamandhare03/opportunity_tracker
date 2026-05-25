<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'status',
        'consultant_details',
        'competing_bidders',
        'bid_status',
        'winner_name',
        'order_value',
        'reason_for_loss',
        'ai_reanalysed',
    ];

    protected $casts = [
        'competing_bidders' => 'array',
        'ai_reanalysed' => 'boolean',
    ];

    // Status Constants matching the diagram workflow
    const STAGE_FEED_DESIGN = 'feed_design';
    const STAGE_BUDGET_APPROVAL = 'budget_approval';
    const STAGE_TENDER_FLOATING = 'tender_floating';
    const STAGE_BIDDING = 'bidding';
    const STAGE_WIN = 'win';
    const STAGE_LOST = 'lost';
    const STAGE_CANCELLED = 'cancelled';
}
