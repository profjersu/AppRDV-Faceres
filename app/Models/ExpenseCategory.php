<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseCategory extends Model
{
    protected $fillable = ['name', 'slug', 'requires_receipt', 'active'];

    protected function casts(): array
    {
        return [
            'requires_receipt' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(TravelExpense::class);
    }
}
