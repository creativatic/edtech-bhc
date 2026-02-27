<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidDni implements Rule
{
    public function passes($attribute, $value)
    {
        // Validar que sea exactamente 8 dígitos numéricos
        return preg_match('/^\d{8}$/', $value);
    }

    public function message()
    {
        return 'El DNI debe contener exactamente 8 dígitos.';
    }
}