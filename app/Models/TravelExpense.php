<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TravelExpense extends Model
{
    public const STATUSES = [
        'pendente' => 'Pendente',
        'aprovada' => 'Aprovada',
        'reprovada' => 'Reprovada',
        'correcao' => 'Aguardando correção',
        'sem_comprovante' => 'Sem comprovante',
    ];

    public const DOCUMENT_TYPES = [
        'nota_fiscal' => 'Nota Fiscal',
        'cupom_fiscal' => 'Cupom fiscal',
        'recibo' => 'Recibo',
        'outro' => 'Outro',
    ];

    protected $fillable = [
        'travel_request_id',
        'expense_category_id',
        'spent_at',
        'document_type',
        'document_number',
        'description',
        'amount',
        'payment_method',
        'receipt_cpf',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'spent_at' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function travelRequest(): BelongsTo
    {
        return $this->belongsTo(TravelRequest::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
}
