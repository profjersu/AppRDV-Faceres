<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TravelRequest extends Model
{
    public const STATUSES = [
        'rascunho' => 'Rascunho',
        'enviada' => 'Enviada para aprovação',
        'aprovada' => 'Aprovada',
        'prestacao' => 'Em prestação de contas',
        'correcao' => 'Aguardando correção',
        'finalizada' => 'Finalizada',
        'reembolsada' => 'Reembolsada',
        'cancelada' => 'Cancelada',
    ];

    protected $fillable = [
        'company_id',
        'user_id',
        'cost_center_id',
        'collaborator_name',
        'position',
        'destination',
        'purpose',
        'transport_mode',
        'starts_at',
        'ends_at',
        'advance_amount',
        'advance_date',
        'advance_released_at',
        'pix_key',
        'accounting_account',
        'status',
        'submitted_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'advance_date' => 'date',
            'advance_released_at' => 'date',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'advance_amount' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function costCenter(): BelongsTo
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(TravelExpense::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(TravelParticipant::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function totalExpenses(): float
    {
        return (float) $this->expenses->sum('amount');
    }

    public function balance(): float
    {
        return (float) $this->advance_amount - $this->totalExpenses();
    }
}
