<?php

namespace App\Http\Requests;

use App\Services\Comments\DTO\UpdateCommentDTO;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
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
            'text' => 'required|string'
        ];
    }

    public function getData(): UpdateCommentDTO
    {
        return new UpdateCommentDTO(
            $this->route('comment')?->id,
            $this->input('text')
        );
    }
}
