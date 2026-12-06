<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketProgress extends Model
{
    protected $table = 'ticket_progress';

    protected $fillable = [
        'id_ticket',
        'id_user',
        'status',
        'catatan_admin',
        'bukti_admin',
    ];

    protected function casts(): array
    {
        return [
            'bukti_admin' => 'array',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
