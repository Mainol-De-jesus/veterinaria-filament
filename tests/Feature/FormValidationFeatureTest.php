<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class FormValidationFeatureTest extends TestCase
{
    public function test_cedula_rejects_non_numeric_or_invalid_length(): void
    {
        // 1. Con letras
        $v1 = Validator::make(['cedula' => '4021450077A'], ['cedula' => ['required', 'digits:11']]);
        $this->assertTrue($v1->fails());

        // 2. Con 10 dígitos (falta uno)
        $v2 = Validator::make(['cedula' => '4021450077'], ['cedula' => ['required', 'digits:11']]);
        $this->assertTrue($v2->fails());

        // 3. Con 12 dígitos (sobra uno)
        $v3 = Validator::make(['cedula' => '402145007755'], ['cedula' => ['required', 'digits:11']]);
        $this->assertTrue($v3->fails());

        // 4. Exactamente 11 dígitos numéricos
        $v4 = Validator::make(['cedula' => '40214500775'], ['cedula' => ['required', 'digits:11']]);
        $this->assertFalse($v4->fails());
    }

    public function test_telefono_rejects_non_numeric_or_invalid_length(): void
    {
        // 1. Con letras
        $v1 = Validator::make(['telefono' => '809555ABCD'], ['telefono' => ['required', 'digits:10']]);
        $this->assertTrue($v1->fails());

        // 2. Con 9 dígitos
        $v2 = Validator::make(['telefono' => '809555123'], ['telefono' => ['required', 'digits:10']]);
        $this->assertTrue($v2->fails());

        // 3. Con 11 dígitos
        $v3 = Validator::make(['telefono' => '80955512345'], ['telefono' => ['required', 'digits:10']]);
        $this->assertTrue($v3->fails());

        // 4. Exactamente 10 dígitos numéricos
        $v4 = Validator::make(['telefono' => '8095551234'], ['telefono' => ['required', 'digits:10']]);
        $this->assertFalse($v4->fails());
    }

    public function test_solo_letras_regex_rejects_numbers_and_symbols(): void
    {
        $pattern = '/^[\p{L}\s]+$/u';

        // Con números -> debe fallar
        $this->assertSame(0, preg_match($pattern, 'Juan Carlos 3ro'));

        // Con caracteres extraños -> debe fallar
        $this->assertSame(0, preg_match($pattern, 'Pedro @ Gómez'));

        // Con letras en español, acentos, diéresis y espacios -> debe pasar
        $this->assertSame(1, preg_match($pattern, 'José María Gómez Peña'));
        $this->assertSame(1, preg_match($pattern, 'Agüero'));
    }
}
