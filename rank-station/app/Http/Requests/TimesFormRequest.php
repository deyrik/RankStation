<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimesFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $time = $this->route('time');
        $timeId = is_object($time) ? $time->id : $time;

        return [
            'nome' => ['required', 'string', 'min:3', 'max:50'],
            'tecnico_id' => ['required', 'unique:times,tecnico_id,'.$timeId,]
        ];
    }

    public function messages()
    {
        return [
            'nome.required' => "O campo nome é obrigatório.",
            'nome.min' => "O campo nome deve ter pelo menos :min caracteres.",
            'nome.max' => "O campo nome deve ter no máximo :max caracteres.",
            'tecnico_id.required' => "O campo técnico é obrigatório!",
            'tecnico_id.unique' => 'Este Técnico já está associado a outro time.'
        ];
    }
}
