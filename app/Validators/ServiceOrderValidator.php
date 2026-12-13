<?php

namespace App\Validators;

use Illuminate\Support\Facades\Validator;

class ServiceOrderValidator
{
    public function validate(array $data): void
    {
        Validator::make($data, [
            'vin' => ['nullable', 'regex:/^[A-HJ-NPR-Z0-9]{17}$/i'], // у VIN немає літер I, O, Q
        ], [
            'vin.regex' => 'Невірний формат VIN',
        ])->validate();
    }
}