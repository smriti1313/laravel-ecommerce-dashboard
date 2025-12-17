<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DashboardFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'status' => ['nullable', 'in:pending,processing,completed,cancelled,refunded'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'min_amount' => ['nullable', 'numeric', 'min:0'],
            'max_amount' => ['nullable', 'numeric', 'min:0', 'gte:min_amount'],
            'category' => ['nullable', 'string'],
            'search' => ['nullable', 'string', 'max:255'],
            'sort_by' => ['nullable', 'in:ordered_at,total,order_number,customer_id'],
            'direction' => ['nullable', 'in:asc,desc'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sort_by' => $this->sort_by ?? 'ordered_at',
            'direction' => $this->direction ?? 'desc',
        ]);
    }
}
