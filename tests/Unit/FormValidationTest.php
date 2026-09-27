<?php

namespace Tests\Unit;

use App\Support\FormValidation;
use PHPUnit\Framework\TestCase;

class FormValidationTest extends TestCase
{
    public function test_cedula_component_configuration(): void
    {
        $input = FormValidation::cedula('cedula', 'Cédula / ID', null, null, true);

        $this->assertEquals('cedula', $input->getName());
        $this->assertEquals('Cédula / ID', $input->getLabel());
        $this->assertEquals(11, $input->getMaxLength());
        $this->assertEquals(11, $input->getMinLength());
        $this->assertTrue($input->isRequired());
    }

    public function test_telefono_component_configuration(): void
    {
        $input = FormValidation::telefono('telefono', 'Teléfono', true);

        $this->assertEquals('telefono', $input->getName());
        $this->assertEquals('Teléfono', $input->getLabel());
        $this->assertEquals(10, $input->getMaxLength());
        $this->assertEquals(10, $input->getMinLength());
        $this->assertTrue($input->isRequired());
    }

    public function test_solo_letras_component_configuration(): void
    {
        $input = FormValidation::soloLetras('nombre', 'Nombre', true, 80);

        $this->assertEquals('nombre', $input->getName());
        $this->assertEquals(80, $input->getMaxLength());
        $this->assertTrue($input->isRequired());
    }
}
