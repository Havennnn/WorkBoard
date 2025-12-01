<?php

namespace App\Http\Requests\Project\Task;

use Illuminate\Foundation\Http\FormRequest;

class TaskUpdateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:64',
            'assignee_id' => 'sometimes|integer|exists:users,id',
            'due_date' => 'sometimes|date|after_or_equal:today'
        ];
    }
}
