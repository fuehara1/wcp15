<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PuntoPaqarRequest extends FormRequest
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
            'name' => 'required',
            'cuit' => 'required',
            'provincia' => 'required',
            'email' => 'required',
            'localidad' => 'required',
            'celular' => 'required',
            'calle' => 'required',
            'g-recaptcha-response' => 'required|recaptcha',
        ];
    }

    /**
     * Get the name to each attribute.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Razón Social/Nombre y Apellido',
            'cuit' => 'CUIT',
            'provincia' => 'Provincia',
            'email' => 'Correo Electrónico',
            'localidad' => 'Localidad',
            'celular' => 'Celular',
            'calle' => 'Dirección',
            'g-recaptcha-response' => 'Recaptcha',
        ];
    }
}
