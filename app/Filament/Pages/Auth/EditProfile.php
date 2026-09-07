<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EditProfile extends BaseEditProfile
{
    protected static ?string $title = 'Mi Perfil y Seguridad';

    protected static ?string $navigationLabel = 'Mi Perfil';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación de la Cuenta')
                    ->description('Tu usuario y credencial principal de acceso al sistema')
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getEmailConfirmationFormComponent(),
                    ]),

                Section::make('Seguridad y Contraseña')
                    ->description('Por tu seguridad, cualquier cambio de correo electrónico o actualización de contraseña exige validar tu contraseña actual.')
                    ->schema([
                        $this->getCurrentPasswordFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }

    protected function getNameFormComponent(): Component
    {
        return TextInput::make('name')
            ->label('Nombre de usuario')
            ->disabled()
            ->dehydrated(false)
            ->helperText('El nombre de usuario está protegido y solo puede ser gestionado por un administrador.');
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Correo electrónico')
            ->email()
            ->required()
            ->maxLength(255)
            ->unique('users', 'email', ignoreRecord: true)
            ->regex('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/')
            ->validationMessages([
                'regex' => 'El formato del correo no es válido. Debe tener una estructura como usuario@dominio.com.',
                'unique' => 'Este correo electrónico ya está registrado en otra cuenta del sistema.',
                'required' => 'El correo electrónico es obligatorio.',
            ])
            ->helperText('⚠️ Credencial de acceso. Si lo modificas, deberás confirmarlo e ingresar tu contraseña actual abajo.')
            ->dehydrateStateUsing(fn ($state) => strtolower(trim((string) $state)));
    }

    protected function getEmailConfirmationFormComponent(): Component
    {
        return TextInput::make('emailConfirmation')
            ->label('Confirmar nuevo correo electrónico')
            ->email()
            ->autocomplete('email')
            ->required(fn (Get $get): bool => strtolower(trim((string) $get('email'))) !== strtolower((string) auth()->user()?->email))
            ->same('email')
            ->validationMessages([
                'same' => 'La confirmación no coincide con el nuevo correo electrónico ingresado.',
                'required' => 'Debes confirmar el nuevo correo electrónico para evitar errores de escritura.',
            ])
            ->helperText('Reescribe el nuevo correo para evitar perder el acceso al sistema por una letra incorrecta.')
            ->dehydrated(false);
    }

    protected function getCurrentPasswordFormComponent(): Component
    {
        return TextInput::make('currentPassword')
            ->label('Contraseña actual (obligatoria para autorizar cambios)')
            ->password()
            ->revealable()
            ->autocomplete('current-password')
            ->currentPassword(guard: filament()->getAuthGuard())
            ->required(function (Get $get): bool {
                $emailChanged = strtolower(trim((string) $get('email'))) !== strtolower((string) auth()->user()?->email);
                $passwordChanged = filled($get('password'));

                return $emailChanged || $passwordChanged;
            })
            ->validationMessages([
                'current_password' => 'La contraseña actual ingresada es incorrecta. No se autorizó la modificación.',
                'required' => 'Debes ingresar tu contraseña actual para autorizar cambios en el correo o contraseña.',
            ])
            ->helperText('🔒 Medida de protección contra accesos no autorizados al cambiar correo o contraseña.')
            ->dehydrated(false);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Nueva contraseña')
            ->password()
            ->revealable()
            ->autocomplete('new-password')
            ->rule(
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->symbols()
            )
            ->helperText('Mínimo 8 caracteres: debe incluir mayúsculas, minúsculas y caracteres especiales (@, $, #, %, *, etc.).')
            ->dehydrated(fn ($state): bool => filled($state))
            ->dehydrateStateUsing(fn ($state): string => Hash::make($state))
            ->same('passwordConfirmation');
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('passwordConfirmation')
            ->label('Confirmar nueva contraseña')
            ->password()
            ->revealable()
            ->autocomplete('new-password')
            ->required(fn (Get $get): bool => filled($get('password')))
            ->helperText('Vuelve a escribir la nueva contraseña para confirmarla.')
            ->dehydrated(false);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['email'])) {
            $data['email'] = strtolower(trim((string) $data['email']));
        }

        return $data;
    }
}
