<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use \App\Traits\RecordsActivity;

    protected $fillable = [
        'asset_id',
        'borrower_id',
        'borrowing_unit',
        'responsible_person',
        'purpose',
        'borrowed_at',
        'expected_return_at',
        'returned_at',
        'status',
        'approved_by',
        'approved_at',
        'returned_to',
        'return_notes',
        'return_condition',
        'document_path',
        'return_document_path',
        'signer_id',
        'receiver_id',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'expected_return_at' => 'datetime',
        'returned_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function approver(): BelongsTo // For future use or auto-fill with current user
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_to');
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signer_id');
    }

    public function returnReceiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
