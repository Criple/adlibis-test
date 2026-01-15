<?php

namespace App\Http\Requests;

use App\Services\Comments\DTO\CreateCommentDTO;
use Illuminate\Foundation\Http\FormRequest;

class CreateCommentRequest extends FormRequest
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
            'user_id' => 'required|integer|exists:users,id',
            'commentable_id' => 'required|integer',
            'commentable_type' => 'required|string',
            'text' => 'required|string'
        ];
    }

    public function getData(): CreateCommentDTO
    {
        return new CreateCommentDTO(
            $this->input('user_id'),
            $this->input('commentable_id'),
            $this->input('commentable_type'),
            $this->input('text', '')
        );
    }
}
