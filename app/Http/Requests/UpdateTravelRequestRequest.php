<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTravelRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'cost_center_id' => ['nullable', 'exists:cost_centers,id'],
            'collaborator_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'purpose' => ['required', 'string', 'max:255'],
            'transport_mode' => ['required', 'string', 'max:100'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'advance_amount' => ['nullable', 'numeric', 'min:0'],
            'advance_date' => ['nullable', 'date'],
            'advance_released_at' => ['nullable', 'date'],
            'pix_key' => ['nullable', 'string', 'max:255'],
            'accounting_account' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:rascunho,enviada,aprovada,prestacao,correcao,finalizada,reembolsada,cancelada'],
            'participants' => ['nullable', 'array'],
            'participants.*.user_id' => ['nullable', 'exists:users,id'],
            'participants.*.traveler_id' => ['nullable', 'exists:travelers,id'],
            'participants.*.name' => ['nullable', 'string', 'max:255'],
            'participants.*.position' => ['nullable', 'string', 'max:255'],
            'participants.*.document' => ['nullable', 'string', 'max:30'],
            'participants.*.pix_key' => ['nullable', 'string', 'max:255'],
            'participants.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
