<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PromocionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        return [
            'titulo' => 'required',
            'archivo' => 'required',
            'desde' => 'required',
            'hasta' => 'required',
            'habilitado' => 'required',
        ];
    }

    /**
     * Get the name to each attribute.
     */
    public function attributes(): array
    {
        return [
            'titulo' => 'Título',
            'archivo' => 'Nombre Archivo',
            'desde' => 'Fecha desde',
            'hasta' => 'Fecha hasta',
            'cuil' => 'Habilitado',
        ];
    }
}
