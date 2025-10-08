<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreLibroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Could not save Libro',
                'errors' => $validator->errors(),
            ], 500)
        );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'isbn' => 'required|string|max:20|unique:libros,isbn',
            'anio_publicacion' => 'nullable|integer|min:0|max:' . date('Y'),
            'editorial' => 'nullable|string|max:100',
            'categoria' => 'nullable|string|max:100',
            'cantidad_ejemplares' => 'required|integer|min:1',
            'ejemplares_disponibles' => 'required|integer|min:0',
            'estado' => 'nullable|string|in:disponible,prestado',
            'imagen_url' => 'nullable|url|max:255',
        ];
    }
}
