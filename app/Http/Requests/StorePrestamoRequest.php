<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrestamoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'usuario_id' => 'required|integer|exists:usuarios,usuario_id',
        'libro_id' => 'required|integer|exists:libros,libro_id',
        'fecha_prestamo' => 'nullable|date', 
        'fecha_devolucion_esperada' => 'required|date|after_or_equal:fecha_prestamo',
        'fecha_devolucion_real' => 'nullable|date',
        'estado' => 'nullable|in:activo,completado,atrasado',
    ];
}

}
