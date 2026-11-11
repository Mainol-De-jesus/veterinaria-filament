<div class="vet-login-layout">
    <aside class="vet-login-story">
        <div class="vet-login-brand">
            <span class="vet-login-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4.5 9.5a1.5 1.5 0 1 0 3 0 1.5 1.5 0 0 0-3 0Zm4-3a1.5 1.5 0 1 0 3 0 1.5 1.5 0 0 0-3 0Zm7 0a1.5 1.5 0 1 0 3 0 1.5 1.5 0 0 0-3 0Zm4 3a1.5 1.5 0 1 0 3 0 1.5 1.5 0 0 0-3 0ZM12 11c-2.4 0-4.5 1.7-4.5 4 0 2.2 1.8 4 4.5 4s4.5-1.8 4.5-4c0-2.3-2.1-4-4.5-4Z" fill="currentColor" />
                </svg>
            </span>
            <span>{{ filament()->getBrandName() }}</span>
        </div>

        <div class="vet-login-message">
            <span class="vet-login-eyebrow">GESTIÓN VETERINARIA INTEGRAL</span>
            <h2>Cuidar de ellos<br>es nuestra vocación.</h2>
            <p>Una atención cercana comienza con una clínica organizada. Todo lo que necesitas para cuidar mejor, en un solo lugar.</p>

            <div class="vet-login-benefits">
                <div>
                    <span class="vet-login-benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M8 3v3m8-3v3M4.5 9h15M6 5h12a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span><strong>Agenda y atención</strong><small>Organiza cada visita y seguimiento</small></span>
                </div>
                <div>
                    <span class="vet-login-benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 20s-7.5-4.4-7.5-10a4.2 4.2 0 0 1 7.5-2.6A4.2 4.2 0 0 1 19.5 10c0 5.6-7.5 10-7.5 10Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span><strong>Historial de pacientes</strong><small>Información clínica siempre a mano</small></span>
                </div>
            </div>
        </div>

        <div class="vet-login-art" aria-hidden="true">
            <div class="vet-login-art-orbit vet-login-art-orbit-one"></div>
            <div class="vet-login-art-orbit vet-login-art-orbit-two"></div>
            <svg class="vet-login-pet" viewBox="0 0 300 270" fill="none">
                <path d="M83 101c-17-40-11-67 4-70 18-3 35 27 43 51m83 19c17-40 11-67-4-70-18-3-35 27-43 51" stroke="currentColor" stroke-width="13" stroke-linecap="round"/>
                <path d="M53 151c0-48 38-79 97-79s97 31 97 79c0 56-43 91-97 91s-97-35-97-91Z" fill="currentColor" fill-opacity=".12" stroke="currentColor" stroke-width="4"/>
                <path d="M112 145v2m76-2v2" stroke="currentColor" stroke-width="12" stroke-linecap="round"/>
                <path d="M136 179c8 7 20 7 28 0" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                <path d="M132 162c0-7 8-12 18-12s18 5 18 12c0 8-8 12-18 12s-18-4-18-12Z" fill="currentColor"/>
                <path d="M150 174v7m0 0c-6 7-14 8-20 4m20-4c6 7 14 8 20 4" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            </svg>
            <span class="vet-login-art-caption">Bienestar para cada etapa de su vida</span>
        </div>

        <p class="vet-login-footer">Tecnología para una atención con más corazón.</p>
    </aside>

    <section class="vet-login-form-panel" aria-label="Acceso al sistema">
        <x-filament-panels::page.simple>
            {{ $this->content }}
        </x-filament-panels::page.simple>
    </section>
</div>
