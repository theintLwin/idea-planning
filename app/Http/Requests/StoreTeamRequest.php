<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreTeamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

      protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            back()
                ->withErrors($validator, 'createTeam')
                ->withInput()
                ->with('openCreateTeamModal', true)
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'name' => ['required','string', 'max:255'],
            'description' => ['nullable','string', 'max:255']
        ];
    }
}
