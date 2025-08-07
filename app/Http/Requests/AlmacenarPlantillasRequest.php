<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlmacenarPlantillasRequest extends FormRequest
{

    protected $stopOnFirstFailure = true;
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
            'nombre_archivo' => [
                'bail',
                'required',
                'regex:/^[A-Za-z0-9 _-]+$/u', // Solo letras, números, espacios, guiones y guiones bajos
                'not_regex:/[\x{1F600}-\x{1F64F}\x{1F300}-\x{1F5FF}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u', // Sin emojis
                'max:255',
            ],
            'archivo' => [
                'bail',
                'required',
                'file',
                'mimes:xlsx,csv,xls',
                'max:3072', // 3MB en kilobytes
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_archivo.required' => 'El nombre del archivo es obligatorio.',
            'nombre_archivo.regex' => 'El nombre solo puede contener letras, números, espacios, guiones y guiones bajos.',
            'nombre_archivo.not_regex' => 'El nombre no puede contener emojis ni caracteres especiales.',
            'nombre_archivo.max' => 'El nombre no debe exceder los 255 caracteres.',

            'archivo.required' => 'Debe seleccionar un archivo para subir.',
            'archivo.file' => 'El archivo debe ser un archivo válido.',
            'archivo.mimes' => 'El archivo debe ser de tipo: xlsx, csv o xls.',
            'archivo.max' => 'El archivo no debe ser mayor a 3MB.',
        ];
    }
}
