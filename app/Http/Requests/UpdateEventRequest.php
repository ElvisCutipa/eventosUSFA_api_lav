<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requiredRule = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'title' => [$requiredRule, 'string', 'max:255'],
            'description' => [$requiredRule, 'string'],
            'category' => [$requiredRule, 'string', 'max:255'],
            'event_date' => [$requiredRule, 'date'],
            'location' => [$requiredRule, 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ];
    }
}