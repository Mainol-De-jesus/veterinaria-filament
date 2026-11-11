@php
    $empresa = \App\Models\Empresa::current();
    $nombre = $empresa?->nombre_comercial ?: 'Veterinaria';
    $eslogan = $empresa?->eslogan;
    $logoUrl = $empresa?->logo_url;
@endphp

<div class="fi-brand-logo flex items-center gap-2.5 h-full select-none py-1">
    @if ($logoUrl)
        <img 
            src="{{ $logoUrl }}" 
            alt="{{ $nombre }}" 
            class="h-9 w-auto max-w-[120px] rounded-lg object-contain drop-shadow"
            onerror="this.style.display='none'; document.getElementById('brand-logo-fallback')?.classList.remove('hidden');"
        />
        <div id="brand-logo-fallback" class="fi-brand-logo-fallback hidden h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-600 via-blue-500 to-cyan-400 text-white shadow-lg shadow-blue-600/30 ring-1 ring-white/20">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                <path d="M4.5 9.5c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zm4-3c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zm7 0c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zm4 3c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zM12 11c-2.34 0-4.5 1.66-4.5 4 0 2.21 1.79 4 4.5 4s4.5-1.79 4.5-4c0-2.34-2.16-4-4.5-4z"/>
            </svg>
        </div>
    @else
        <!-- Emblema de Cruz Veterinaria & Huella Pro -->
        <div class="fi-brand-logo-fallback flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-600 via-blue-500 to-cyan-400 text-white shadow-lg shadow-blue-600/30 ring-1 ring-white/20">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                <path d="M4.5 9.5c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zm4-3c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zm7 0c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zm4 3c0 .83.67 1.5 1.5 1.5s1.5-.67 1.5-1.5-.67-1.5-1.5-1.5-1.5.67-1.5 1.5zM12 11c-2.34 0-4.5 1.66-4.5 4 0 2.21 1.79 4 4.5 4s4.5-1.79 4.5-4c0-2.34-2.16-4-4.5-4z"/>
            </svg>
        </div>
    @endif

    <div class="flex flex-col justify-center text-start leading-tight">
        <span class="fi-brand-name text-base font-extrabold tracking-tight">
            {{ $nombre }}
        </span>
        @if ($eslogan)
            <span class="text-[10px] font-semibold tracking-wider text-blue-300/80 uppercase line-clamp-1">
                {{ \Illuminate\Support\Str::limit($eslogan, 32) }}
            </span>
        @endif
    </div>
</div>
