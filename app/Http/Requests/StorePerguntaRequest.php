<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePerguntaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * A rota é /eventos/{id}/perguntas, então o evento_id vem da URL
     * (e não de um campo que o usuário poderia adulterar).
     */
    protected function prepareForValidation(): void
    {
        if ($this->route('id') !== null) {
            $this->merge(['evento_id' => $this->route('id')]);
        }
    }

    /**
     * TICKET #001
     */
    public function rules(): array
    {
        return [
            'texto'     => ['required', 'string', 'min:10', 'max:255'],
            'evento_id' => ['required', 'exists:eventos,id'],
        ];
    }
}
