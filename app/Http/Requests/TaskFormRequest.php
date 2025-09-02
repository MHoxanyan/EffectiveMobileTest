<?php

namespace App\Http\Requests;

use App\DTO\TaskDTO;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $title
 * @property string|null $description
 * @property int|null $status
 */
class TaskFormRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => ['integer', 'exists:tasks,id'],
            'title' => ['string', 'required', 'max:255'],
            'description' => ['string', 'max:255'],
            'status' => ['integer'],
        ];
    }

    /**
     * @return TaskDTO
     */
    public function makeDTO(): TaskDTO
    {
        return new TaskDTO(
            title: $this->title,
            description: $this->description,
            status: $this->status ?? 0,
        );
    }
}
