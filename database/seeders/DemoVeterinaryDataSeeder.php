<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoVeterinaryDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            [$speciesIds, $breeds] = $this->seedSpeciesAndBreeds();
            $staff = $this->seedUsersAndEmployees();
            [$clients, $pets] = $this->seedClientsAndPets($breeds);
            $vaccines = $this->seedVaccines($speciesIds);

            $this->seedClinicalRecords($staff, $clients, $pets, $vaccines);
        });

        $this->command->info('Datos demo creados: más de 500 registros operativos relacionados.');
        $this->command->warn('Cuentas demo: contraseña inicial "password". Cámbiala antes de publicar la aplicación.');
    }

    private function seedSpeciesAndBreeds(): array
    {
        $definitions = [
            'Perro' => ['Mestizo', 'Labrador Retriever', 'Caniche', 'Pastor Alemán', 'Beagle', 'Bulldog Francés'],
            'Gato' => ['Mestizo', 'Siamés', 'Persa', 'Maine Coon'],
            'Ave' => ['Canario', 'Periquito'],
            'Conejo' => ['Holandés', 'Cabeza de León'],
            'Roedor' => ['Hámster', 'Cobaya'],
            'Reptil' => ['Tortuga', 'Iguana'],
        ];
        $speciesIds = [];
        $breeds = [];

        foreach ($definitions as $speciesName => $breedNames) {
            $speciesId = DB::table('especies')->where('nombre', $speciesName)->value('id_especie');

            if (! $speciesId) {
                $speciesId = DB::table('especies')->insertGetId([
                    'nombre' => $speciesName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $speciesIds[$speciesName] = $speciesId;

            foreach ($breedNames as $breedName) {
                $breedId = DB::table('razas')
                    ->where('id_especie', $speciesId)
                    ->where('nombre', $breedName)
                    ->value('id_raza');

                if (! $breedId) {
                    $breedId = DB::table('razas')->insertGetId([
                        'id_especie' => $speciesId,
                        'nombre' => $breedName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $breeds[] = ['id' => $breedId, 'species_id' => $speciesId];
            }
        }

        return [$speciesIds, $breeds];
    }

    private function seedUsersAndEmployees(): array
    {
        $definitions = [
            ['email' => 'admin@veterinaria.test', 'name' => 'Administración Demo', 'role' => 'Administrador', 'position' => 'Administrador'],
            ['email' => 'veterinario@veterinaria.test', 'name' => 'Veterinario Demo', 'role' => 'Veterinario', 'position' => 'Médico Veterinario'],
            ['email' => 'recepcion@veterinaria.test', 'name' => 'Recepción Demo', 'role' => 'Recepcionista', 'position' => 'Recepcionista'],
            ['email' => 'farmacia@veterinaria.test', 'name' => 'Farmacia Demo', 'role' => 'Farmacéutico / Cajero', 'position' => 'Farmacéutico / Cajero'],
        ];
        $staff = [];

        foreach ($definitions as $index => $definition) {
            $user = User::firstOrCreate(
                ['email' => $definition['email']],
                [
                    'name' => $definition['name'],
                    'password' => Hash::make(env('DEMO_USERS_PASSWORD', 'password')),
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([$definition['role']]);

            $positionId = DB::table('puestos')->where('nombre', $definition['position'])->value('id_puesto');
            if (! $positionId) {
                $positionId = DB::table('puestos')->insertGetId([
                    'nombre' => $definition['position'],
                    'descripcion' => 'Puesto de demostración para el sistema veterinario.',
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $employeeId = DB::table('empleados')->where('email', $definition['email'])->value('id_empleado');
            if (! $employeeId) {
                $employeeId = DB::table('empleados')->insertGetId([
                    'id_puesto' => $positionId,
                    'user_id' => $user->id,
                    'cedula' => sprintf('DEMO-EMP-%03d', $index + 1),
                    'nombre' => $definition['name'],
                    'apellido' => 'Veterinaria',
                    'telefono' => sprintf('809-555-%04d', $index + 1),
                    'email' => $definition['email'],
                    'fecha_ingreso' => now()->subMonths(6)->toDateString(),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $staff[$definition['role']] = ['user_id' => $user->id, 'employee_id' => $employeeId];
        }

        return $staff;
    }

    private function seedClientsAndPets(array $breeds): array
    {
        $faker = Factory::create('es_ES');
        $faker->seed(20260929);
        $clients = [];

        for ($index = 1; $index <= 50; $index++) {
            $cedula = sprintf('DEMO-CLI-%04d', $index);
            $clientId = DB::table('clientes')->where('cedula', $cedula)->value('id_cliente');

            if (! $clientId) {
                $clientId = DB::table('clientes')->insertGetId([
                    'cedula' => $cedula,
                    'nombre' => $faker->firstName(),
                    'apellido' => $faker->lastName(),
                    'telefono' => $faker->numerify('809-###-####'),
                    'email' => sprintf('cliente%03d@example.test', $index),
                    'direccion' => $faker->address(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $clients[] = $clientId;
        }

        $pets = [];
        for ($index = 1; $index <= 100; $index++) {
            $clientId = $clients[intdiv($index - 1, 2)];
            $name = sprintf('Mascota Demo %03d', $index);
            $breed = $breeds[($index - 1) % count($breeds)];
            $petId = DB::table('mascotas')
                ->where('id_cliente', $clientId)
                ->where('nombre', $name)
                ->value('id_mascota');

            if (! $petId) {
                $legacyName = '% Demo ' . sprintf('%03d', $index);
                $petId = DB::table('mascotas')
                    ->where('id_cliente', $clientId)
                    ->where('nombre', 'like', $legacyName)
                    ->value('id_mascota');

                if ($petId) {
                    DB::table('mascotas')->where('id_mascota', $petId)->update(['nombre' => $name]);
                }
            }

            if (! $petId) {
                $petId = DB::table('mascotas')->insertGetId([
                    'id_cliente' => $clientId,
                    'id_raza' => $breed['id'],
                    'nombre' => $name,
                    'sexo' => $index % 2 === 0 ? 'H' : 'M',
                    'color' => $faker->safeColorName(),
                    'fecha_nacimiento' => $faker->dateTimeBetween('-15 years', '-2 months')->format('Y-m-d'),
                    'peso' => $faker->randomFloat(2, 1, 45),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $pets[] = ['id' => $petId, 'client_id' => $clientId, 'species_id' => $breed['species_id']];
        }

        return [$clients, $pets];
    }

    private function seedVaccines(array $speciesIds): array
    {
        $definitions = [
            ['Rabia canina', 'Perro'], ['Polivalente canina', 'Perro'], ['Bordetella', 'Perro'],
            ['Rabia felina', 'Gato'], ['Triple felina', 'Gato'], ['Leucemia felina', 'Gato'],
            ['Enfermedad de Newcastle', 'Ave'], ['Mixomatosis', 'Conejo'],
            ['Enfermedad hemorrágica viral', 'Conejo'], ['Fiebre hemorrágica', 'Roedor'],
            ['Herpesvirus', 'Reptil'],
        ];
        $vaccinesBySpecies = [];

        foreach ($definitions as [$name, $speciesName]) {
            $speciesId = $speciesIds[$speciesName];
            $vaccineId = DB::table('vacunas')
                ->where('nombre', $name)
                ->where('id_especie', $speciesId)
                ->value('id_vacuna');

            if (! $vaccineId) {
                $vaccineId = DB::table('vacunas')->insertGetId([
                    'nombre' => $name,
                    'descripcion' => 'Registro de demostración; validar el esquema con el veterinario tratante.',
                    'id_especie' => $speciesId,
                    'dosis' => 1,
                    'unidad_medida' => 'ml',
                    'edad_recomendada' => 60,
                    'intervalo_refuerzo_dias' => 365,
                    'estado' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $vaccinesBySpecies[$speciesId][] = $vaccineId;
        }

        return $vaccinesBySpecies;
    }

    private function seedClinicalRecords(array $staff, array $clients, array $pets, array $vaccines): void
    {
        $adminId = $staff['Administrador']['user_id'];
        $vetId = $staff['Veterinario']['user_id'];
        $vetEmployeeId = $staff['Veterinario']['employee_id'];
        $products = DB::table('productos')
            ->orderBy('id_producto')
            ->get(['id_producto', 'nombre', 'precio_venta'])
            ->all();
        $appointments = [];
        $consultations = [];

        for ($index = 1; $index <= 100; $index++) {
            $pet = $pets[$index - 1];
            $reason = sprintf('Consulta demostrativa %03d', $index);
            $date = now()->subDays(($index - 1) % 90)->setTime(8 + ($index % 9), 0);
            $appointmentId = DB::table('citas')
                ->where('id_mascota', $pet['id'])
                ->where('motivo', $reason)
                ->value('id_cita');

            if (! $appointmentId) {
                $appointmentId = DB::table('citas')->insertGetId([
                    'id_mascota' => $pet['id'],
                    'id_empleado' => $vetEmployeeId,
                    'fecha_hora' => $date,
                    'motivo' => $reason,
                    'estado' => $index <= 80 ? 'Atendida' : 'Pendiente',
                    'created_by' => $adminId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $appointments[] = $appointmentId;

            if ($index <= 80) {
                $consultationId = DB::table('consultas')->where('id_cita', $appointmentId)->value('id_consulta');
                if (! $consultationId) {
                    $consultationId = DB::table('consultas')->insertGetId([
                        'id_cita' => $appointmentId,
                        'id_mascota' => $pet['id'],
                        'id_empleado' => $vetEmployeeId,
                        'peso' => 5 + ($index % 35),
                        'temperatura' => 38.0 + (($index % 8) / 10),
                        'frecuencia_cardiaca' => 80 + ($index % 50),
                        'frecuencia_respiratoria' => 18 + ($index % 20),
                        'anamnesis' => 'Consulta preventiva de demostración.',
                        'examen_fisico' => 'Evaluación general registrada para datos de prueba.',
                        'diagnostico_presuntivo' => 'Paciente estable; diagnóstico orientativo de demostración.',
                        'diagnostico_definitivo' => 'Sin hallazgos críticos en el registro de prueba.',
                        'tratamiento' => 'Seguimiento según criterio del veterinario tratante.',
                        'estado' => 'cerrada',
                        'created_by' => $vetId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $consultations[] = $consultationId;
            }
        }

        foreach (array_slice($consultations, 0, 40) as $index => $consultationId) {
            if (! DB::table('recetas')->where('id_consulta', $consultationId)->exists()) {
                DB::table('recetas')->insert([
                    'id_consulta' => $consultationId,
                    'id_producto' => $products ? $products[$index % count($products)]->id_producto : null,
                    'medicamento' => $products ? $products[$index % count($products)]->nombre : 'Tratamiento demostrativo',
                    'dosis' => 1,
                    'unidad_medida' => 'tableta',
                    'via_administracion' => 'oral',
                    'frecuencia_valor' => 12,
                    'frecuencia_tipo' => 'horas',
                    'fecha_inicio' => now()->subDays(10)->toDateString(),
                    'fecha_fin' => now()->subDays(5)->toDateString(),
                    'duracion_dias' => 5,
                    'indicaciones' => 'Dato de prueba; no usar como indicación clínica real.',
                    'created_by' => $vetId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach (array_slice($consultations, 0, 60) as $index => $consultationId) {
            $description = sprintf('Seguimiento demostrativo %03d', $index + 1);
            if (! DB::table('evolucions')->where('id_consulta', $consultationId)->where('descripcion', $description)->exists()) {
                DB::table('evolucions')->insert([
                    'id_consulta' => $consultationId,
                    'fecha_hora' => now()->subDays(60 - $index),
                    'descripcion' => $description,
                    'cambios_tratamiento' => 'Sin cambios en el registro de demostración.',
                    'respuesta_paciente' => 'Evolución estable de prueba.',
                    'peso' => 5 + ($index % 35),
                    'temperatura' => 38.0,
                    'frecuencia_cardiaca' => 90 + ($index % 30),
                    'frecuencia_respiratoria' => 20 + ($index % 15),
                    'estado_clinico' => 'estable',
                    'created_by' => $vetId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $vaccinationIds = [];
        for ($index = 0; $index < 40; $index++) {
            $pet = $pets[$index];
            $speciesVaccines = $vaccines[$pet['species_id']];
            $vaccineId = $speciesVaccines[$index % count($speciesVaccines)];
            $appliedAt = now()->subDays($index * 3)->toDateString();
            $vaccinationId = DB::table('vacunaciones')
                ->where('id_mascota', $pet['id'])
                ->where('id_vacuna', $vaccineId)
                ->value('id_vacunacion');

            if (! $vaccinationId) {
                $vaccinationId = DB::table('vacunaciones')->insertGetId([
                    'id_mascota' => $pet['id'],
                    'id_vacuna' => $vaccineId,
                    'id_consulta' => $consultations[$index],
                    'fecha_aplicacion' => $appliedAt,
                    'hora_aplicacion' => '10:00:00',
                    'duracion_minutos' => 15,
                    'proxima_fecha' => now()->addDays(365 - ($index * 3))->toDateString(),
                    'peso' => 4 + ($index % 30),
                    'temperatura' => 38.0,
                    'observaciones' => 'Registro de vacunación de demostración.',
                    'confirmado' => true,
                    'fecha_confirmacion' => now()->subDays($index * 3),
                    'metodo_confirmacion' => 'llamada',
                    'estado' => true,
                    'estado_vacuna' => 'aplicada',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $vaccinationIds[] = $vaccinationId;
        }

        foreach (array_slice($vaccinationIds, 0, 5) as $index => $vaccinationId) {
            $previousDate = now()->subDays(400 + $index)->toDateString();
                if (! DB::table('vacunacion_historial')->where('id_vacunacion', $vaccinationId)->where('motivo', 'Reprogramación registrada para demostración.')->exists()) {
                DB::table('vacunacion_historial')->insert([
                    'id_vacunacion' => $vaccinationId,
                    'fecha_anterior' => $previousDate,
                    'fecha_nueva' => now()->addDays(365 - ($index * 3))->toDateString(),
                    'motivo' => 'Reprogramación registrada para demostración.',
                    'usuario_id' => $vetId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        for ($index = 0; $index < 25; $index++) {
            $pet = $pets[$index];
            $eventDate = now()->addDays($index)->toDateString();
            $eventType = $index % 2 === 0 ? 'cita' : 'vacunacion';
            $exists = DB::table('evento_calendarios')
                ->where('mascota_id', $pet['id'])
                ->where('tipo', $eventType)
                ->exists();

            if (! $exists) {
                DB::table('evento_calendarios')->insert([
                    'mascota_id' => $pet['id'],
                    'cliente_id' => $pet['client_id'],
                    'usuario_id' => $adminId,
                    'tipo' => $eventType,
                    'titulo' => 'Seguimiento veterinario demostrativo',
                    'fecha' => $eventDate,
                    'fecha_inicio' => now()->addDays($index)->setTime(9, 0),
                    'fecha_fin' => now()->addDays($index)->setTime(9, 30),
                    'hora' => '09:00:00',
                    'estado' => 'vigente',
                    'prioridad' => $index % 7 === 0 ? 'alta' : 'normal',
                    'estado_evento' => 'programado',
                    'observaciones' => 'Evento de agenda de demostración.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $hospitalizations = [];
        for ($index = 0; $index < 10; $index++) {
            $pet = $pets[70 + $index];
            $admittedAt = now()->subDays(20 + $index)->setTime(11, 0);
            $hospitalizationId = DB::table('hospitalizaciones')
                ->where('id_mascota', $pet['id'])
                ->where('motivo_ingreso', 'Observación clínica de demostración.')
                ->value('id_hospitalizacion');

            if (! $hospitalizationId) {
                $hospitalizationId = DB::table('hospitalizaciones')->insertGetId([
                    'id_mascota' => $pet['id'],
                    'id_cliente' => $pet['client_id'],
                    'id_empleado' => $vetEmployeeId,
                    'fecha_ingreso' => $admittedAt,
                    'fecha_alta' => $admittedAt->copy()->addDay(),
                    'motivo_ingreso' => 'Observación clínica de demostración.',
                    'diagnostico' => 'Caso de prueba sin valor clínico.',
                    'tratamiento' => 'Monitoreo simulado.',
                    'peso_ingreso' => 8 + $index,
                    'temperatura_ingreso' => 38.0,
                    'sala' => 'Observación',
                    'jaula' => sprintf('D-%02d', $index + 1),
                    'tipo' => 'observacion',
                    'estado' => 'alta',
                    'costo_estimado' => 2500,
                    'costo_final' => 2500,
                    'autorizacion_firmada' => true,
                    'observaciones' => 'Registro de demostración.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $hospitalizations[] = ['id' => $hospitalizationId, 'pet' => $pet];
        }

        foreach (array_slice($hospitalizations, 0, 5) as $index => $hospitalization) {
            if (! DB::table('cirugias')->where('id_hospitalizacion', $hospitalization['id'])->exists()) {
                DB::table('cirugias')->insert([
                    'id_mascota' => $hospitalization['pet']['id'],
                    'id_hospitalizacion' => $hospitalization['id'],
                    'id_empleado' => $vetEmployeeId,
                    'fecha_cirugia' => now()->subDays(15 + $index)->setTime(13, 0),
                    'duracion_minutos' => 60,
                    'tipo_cirugia' => 'Procedimiento demostrativo',
                    'diagnostico_preoperatorio' => 'Registro de prueba.',
                    'diagnostico_postoperatorio' => 'Evolución estable en el registro de prueba.',
                    'anestesia_utilizada' => 'Dato demostrativo',
                    'medicacion_postoperatoria' => 'Consultar indicaciones veterinarias reales.',
                    'estado' => 'finalizada',
                    'costo' => 8500,
                    'consentimiento_firmado' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->seedDemoAttachments($consultations, $vetId);
        $this->seedInvoices($pets, $consultations, $products);
    }

    private function seedDemoAttachments(array $consultations, int $userId): void
    {
        for ($index = 0; $index < 10; $index++) {
            $consultationId = $consultations[$index];
            $path = sprintf('demo/consultas/resultado-%03d.txt', $index + 1);
            if (DB::table('consulta_archivos')->where('id_consulta', $consultationId)->where('archivo', $path)->exists()) {
                continue;
            }

            $contents = "ARCHIVO DE DEMOSTRACION\n\nEste documento es ficticio y no contiene resultados clinicos reales.\n";
            Storage::disk('public')->put($path, $contents);
            DB::table('consulta_archivos')->insert([
                'id_consulta' => $consultationId,
                'tipo' => 'resultado',
                'archivo' => $path,
                'nombre_original' => basename($path),
                'tamano' => strlen($contents),
                'mime_type' => 'text/plain',
                'descripcion' => 'Archivo de demostración sin datos clínicos reales.',
                'fecha_estudio' => now()->toDateString(),
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function seedInvoices(array $pets, array $consultations, array $products): void
    {
        for ($index = 0; $index < 30; $index++) {
            $invoiceNumber = sprintf('DEMO-2026-%04d', $index + 1);
            $invoiceId = DB::table('facturas')->where('numero_factura', $invoiceNumber)->value('id_factura');
            $pet = $pets[$index];
            $product = $products ? $products[$index % count($products)] : null;
            $productPrice = $product ? (float) $product->precio_venta : 350.00;
            $subtotal = 1200.00 + $productPrice;
            $tax = round($subtotal * 0.18, 2);
            $invoiceData = [
                'id_cliente' => $pet['client_id'],
                'id_mascota' => $pet['id'],
                'id_consulta' => $consultations[$index],
                'fecha_emision' => now()->subDays($index)->toDateString(),
                'subtotal' => $subtotal,
                'impuesto' => $tax,
                'total' => $subtotal + $tax,
                'estado' => $index % 4 === 0 ? 'pendiente' : 'pagada',
                'observaciones' => 'Factura de demostración; no representa una transacción real.',
            ];

            if (! $invoiceId) {
                $invoiceId = DB::table('facturas')->insertGetId($invoiceData + [
                    'numero_factura' => $invoiceNumber,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('facturas')->where('id_factura', $invoiceId)->update($invoiceData + ['updated_at' => now()]);
            }

            $details = [
                ['concepto' => sprintf('Consulta veterinaria demo %03d', $index + 1), 'price' => 1200.00, 'product_id' => null],
                [
                    'concepto' => sprintf('Producto farmacia demo %03d', $index + 1),
                    'price' => $productPrice,
                    'product_id' => $product?->id_producto,
                ],
            ];

            foreach ($details as $detail) {
                DB::table('factura_detalles')->updateOrInsert(
                    ['id_factura' => $invoiceId, 'concepto' => $detail['concepto']],
                    [
                        'id_factura' => $invoiceId,
                        'id_producto' => $detail['product_id'],
                        'concepto' => $detail['concepto'],
                        'cantidad' => 1,
                        'precio_unitario' => $detail['price'],
                        'subtotal' => $detail['price'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}