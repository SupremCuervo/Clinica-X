@php
    $contents = $contents ?? collect();
    $descriptionContent = $contents->where('content_type', 'description')->where('is_active', true)->first();
    $contactContents = $contents->where('content_type', 'contact')->where('is_active', true)->sortBy('content_order');
@endphp

<div class="contenedor-ayuda">
    <h2 class="titulo-seccion">Soporte y Ayuda</h2>
    
    @if($descriptionContent)
    <div class="ayuda-info">
        @if($descriptionContent->title)
        <h3 class="ayuda-title">{{ $descriptionContent->title }}</h3>
        @endif
        @if($descriptionContent->description)
        <p class="ayuda-description">
            {{ $descriptionContent->description }}
        </p>
        @endif
    </div>
    @else
    <div class="ayuda-info">
        <p class="ayuda-description">
            Si necesitas ayuda o tienes alguna pregunta, no dudes en contactarnos a través de los siguientes medios:
        </p>
    </div>
    @endif
    
    @if($contactContents->count() > 0)
    <div class="ayuda-contactos">
        @foreach($contactContents as $contact)
        <div class="ayuda-contacto-item">
            <button class="ayuda-contacto-button">
                @if($contact->email)
                <i class="fa-solid fa-envelope"></i>
                @elseif($contact->phone)
                <i class="fa-solid fa-phone"></i>
                @else
                <i class="fa-solid fa-address-card"></i>
                @endif
                {{ $contact->title ?? 'Contacto' }}
            </button>
            @if($contact->email)
            <p class="ayuda-contacto-info">{{ $contact->email }}</p>
            @endif
            @if($contact->phone)
            <p class="ayuda-contacto-info">{{ $contact->phone }}</p>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="ayuda-contactos">
        <div class="ayuda-contacto-item">
            <button class="ayuda-contacto-button">
                <i class="fa-solid fa-envelope"></i>
                Correo Electrónico
            </button>
            <p class="ayuda-contacto-info">soporte@clinicaX.com</p>
        </div>
        
        <div class="ayuda-contacto-item">
            <button class="ayuda-contacto-button">
                <i class="fa-solid fa-phone"></i>
                Teléfono
            </button>
            <p class="ayuda-contacto-info">+1 234 567 890</p>
        </div>
    </div>
    @endif
</div>

<style>
.contenedor-ayuda {
    padding: 40px 20px;
    max-width: 1000px;
    margin: 0 auto;
}

.titulo-seccion {
    text-align: center;
    font-size: 32px;
    font-weight: bold;
    color: #192a38;
    margin-bottom: 40px;
}

.ayuda-info {
    text-align: center;
    margin-bottom: 50px;
}

.ayuda-icon {
    width: 60px;
    height: 60px;
    background: #4285F4;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.ayuda-icon i {
    font-size: 30px;
    color: white;
    font-weight: normal;
}

.ayuda-title {
    font-size: 20px;
    font-weight: bold;
    color: #192a38;
    margin: 0 0 15px 0;
}

.ayuda-description {
    font-size: 18px;
    color: #666;
    line-height: 1.6;
    margin: 0;
}

.ayuda-contactos {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.ayuda-contacto-item {
    text-align: center;
    flex: 1;
    min-width: 250px;
    max-width: 350px;
    background: #f5f5f5;
    padding: 20px;
    border-radius: 8px;
}

.ayuda-contacto-button {
    width: 100%;
    padding: 16px 24px;
    background: #4285F4;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.ayuda-contacto-button:hover {
    background: #357ae8;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.ayuda-contacto-button i {
    font-size: 20px;
}

.ayuda-contacto-info {
    font-size: 16px;
    color: #666;
    margin: 0;
    font-weight: 500;
}
</style>

