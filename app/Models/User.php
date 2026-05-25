<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'access_status',
        'access_approved_at',
        'access_rejected_at',
        'position',
        'phone',
        'document',
        'department',
        'pix_key',
        'bank_name',
        'bank_agency',
        'bank_account',
    ];

    public function travelRequests(): HasMany
    {
        return $this->hasMany(TravelRequest::class);
    }

    public function travelParticipations(): HasMany
    {
        return $this->hasMany(TravelParticipant::class);
    }

    public function uploadedAttachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'uploaded_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'administrador';
    }

    public function isCollaborator(): bool
    {
        return $this->role === 'colaborador';
    }

    public function isFinance(): bool
    {
        return $this->role === 'financeiro';
    }

    public function canApproveTravelers(): bool
    {
        return $this->isAdmin() || $this->isFinance();
    }

    public function hasApprovedAccess(): bool
    {
        return $this->isAdmin() || $this->access_status === 'aprovado';
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'access_approved_at' => 'datetime',
            'access_rejected_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
