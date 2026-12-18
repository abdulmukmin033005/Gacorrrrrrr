<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarterOffer extends Model
{
    protected $fillable = [
        'program_id',
        'proposer_id',
        'offered_program_id',
        'offered_item_name',
        'message',
        'status',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposer_id');
    }

    public function offeredProgram(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'offered_program_id');
    }
}
