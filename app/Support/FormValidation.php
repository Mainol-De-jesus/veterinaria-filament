<?php

namespace App\Support;

use Filament\Forms\Components\TextInput;

class FormValidation
{
    /**
     * Campo para Cédula de Identidad Dominicana (exactamente 11 dígitos numéricos).
     */
    public static function cedula(
        string $name = 'cedula',
        string $label = 'Cédula / ID',
        ?string $uniqueTable = null,
        ?string $uniqueColumn = 'cedula',
        bool $required = true
    ): TextInput {
        $input = TextInput::make($name)
            ->label($label)
            ->maxLength(11)
            ->minLength(11)
            ->rule('digits:11')
            ->extraInputAttributes([
                'inputmode' => 'numeric',
                'pattern'   => '[0-9]{11}',
            ])
            ->placeholder('40214500775')
            ->helperText('11 dígitos sin guiones ni espacios.')
            ->validationMessages([
                'digits'   => 'La cédula debe contener exactamente 11 dígitos numéricos sin guiones ni espacios.',
                'min'      => 'La cédula debe tener exactamente 11 dígitos.',
                'max'      => 'La cédula debe tener exactamente 11 dígitos.',
                'unique'   => 'Esta cédula ya está registrada en el sistema.',
                'required' => 'La cédula es obligatoria.',
            ])
            ->dehydrateStateUsing(fn ($state) => filled($state) ? preg_replace('/\D/', '', (string) $state) : null);

        if ($required) {
            $input->required();
        }

        if ($uniqueTable) {
            $input->unique($uniqueTable, $uniqueColumn ?? $name, ignoreRecord: true);
        }

        return $input;
    }

    /**
     * Campo para Números de Teléfono (exactamente 10 dígitos numéricos).
     */
    public static function telefono(
        string $name = 'telefono',
        string $label = 'Teléfono',
        bool $required = false,
        ?string $placeholder = '8095551234'
    ): TextInput {
        $input = TextInput::make($name)
            ->label($label)
            ->tel()
            ->maxLength(10)
            ->minLength(10)
            ->rule('digits:10')
            ->extraInputAttributes([
                'inputmode' => 'tel',
                'pattern'   => '[0-9]{10}',
            ])
            ->placeholder($placeholder ?? '8095551234')
            ->helperText('10 dígitos numéricos (ej: 8091234567).')
            ->validationMessages([
                'digits'   => 'El teléfono debe contener exactamente 10 dígitos numéricos (ej: 8091234567).',
                'min'      => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
                'max'      => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
                'required' => 'El teléfono es obligatorio.',
            ])
            ->dehydrateStateUsing(fn ($state) => filled($state) ? preg_replace('/\D/', '', (string) $state) : null);

        if ($required) {
            $input->required();
        }

        return $input;
    }

    /**
     * Campo exclusivo de texto (solo letras, acentos, diéresis y espacios).
     */
    public static function soloLetras(
        string $name,
        string $label,
        bool $required = true,
        int $max = 100,
        bool $permitirPuntos = false,
        ?string $placeholder = null
    ): TextInput {
        $pattern = $permitirPuntos ? '/^[\p{L}\s\.\'-]+$/u' : '/^[\p{L}\s\'-]+$/u';
        $mensaje = $permitirPuntos
            ? 'Solo se permiten letras, espacios, puntos y guiones.'
            : 'Solo se permiten letras y espacios (no se aceptan números ni caracteres especiales).';

        $input = TextInput::make($name)
            ->label($label)
            ->maxLength($max)
            ->regex($pattern)
            ->validationMessages([
                'regex'    => $mensaje,
                'max'      => "No puede exceder los {$max} caracteres.",
                'required' => "El campo {$label} es obligatorio.",
            ]);

        if ($required) {
            $input->required();
        }

        if ($placeholder) {
            $input->placeholder($placeholder);
        }

        return $input;
    }

    /**
     * Campo para Peso (numérico decimal positivo).
     */
    public static function peso(
        string $name = 'peso',
        string $label = 'Peso',
        bool $required = false,
        float $max = 999.00
    ): TextInput {
        $input = TextInput::make($name)
            ->label($label)
            ->numeric()
            ->step(0.01)
            ->minValue(0.01)
            ->maxValue($max)
            ->suffix('kg')
            ->placeholder('0.00')
            ->validationMessages([
                'numeric'  => 'El peso debe ser un valor numérico.',
                'min'      => 'El peso debe ser mayor a 0 kg.',
                'max'      => "El peso no puede exceder los {$max} kg.",
                'required' => 'El peso es obligatorio.',
            ]);

        if ($required) {
            $input->required();
        }

        return $input;
    }

    /**
     * Campo para Temperatura corporal (°C).
     */
    public static function temperatura(
        string $name = 'temperatura',
        string $label = 'Temperatura',
        bool $required = false
    ): TextInput {
        $input = TextInput::make($name)
            ->label($label)
            ->numeric()
            ->step(0.1)
            ->minValue(20.0)
            ->maxValue(45.0)
            ->suffix('°C')
            ->placeholder('38.5')
            ->helperText('Rango fisiológico: 20°C a 45°C.')
            ->validationMessages([
                'numeric'  => 'La temperatura debe ser numérica.',
                'min'      => 'La temperatura mínima válida es 20°C.',
                'max'      => 'La temperatura máxima válida es 45°C.',
                'required' => 'La temperatura es obligatoria.',
            ]);

        if ($required) {
            $input->required();
        }

        return $input;
    }

    /**
     * Campo numérico entero para frecuencias vitales (cardíaca, respiratoria).
     */
    public static function frecuencia(
        string $name,
        string $label,
        string $suffix = 'lpm',
        bool $required = false,
        int $max = 999
    ): TextInput {
        $input = TextInput::make($name)
            ->label($label)
            ->integer()
            ->minValue(0)
            ->maxValue($max)
            ->suffix($suffix)
            ->validationMessages([
                'integer'  => 'Debe ingresar un número entero válido.',
                'min'      => 'El valor no puede ser negativo.',
                'max'      => "El valor no puede superar {$max} {$suffix}.",
                'required' => "El campo {$label} es obligatorio.",
            ]);

        if ($required) {
            $input->required();
        }

        return $input;
    }

    /**
     * Campo para montos de dinero / costos / precios.
     */
    public static function moneda(
        string $name,
        string $label,
        bool $required = false,
        float $min = 0.00,
        float $max = 999999.99
    ): TextInput {
        $input = TextInput::make($name)
            ->label($label)
            ->numeric()
            ->prefix('RD$')
            ->step(0.01)
            ->minValue($min)
            ->maxValue($max)
            ->placeholder('0.00')
            ->validationMessages([
                'numeric'  => 'Debe ingresar un monto numérico válido.',
                'min'      => 'El monto mínimo permitido es RD$ '.number_format($min, 2, '.', ',').'.',
                'max'      => 'El monto máximo permitido es RD$ '.number_format($max, 2, '.', ',').'.',
                'required' => "El campo {$label} es obligatorio.",
            ]);

        if ($required) {
            $input->required();
        }

        return $input;
    }
}
