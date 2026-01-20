<div class="contenedor-terapeutas">
    <h2 class="titulo-seccion">Terapeutas Disponibles</h2>

    @if($especialistas->count() > 0)
        <div class="therapists-grid">
            @foreach($especialistas as $especialista)
            <div class="therapist-card">
                <div class="therapist-photo">
                    @if($especialista->profile_image)
                        <img src="{{ $especialista->profile_photo_url }}" alt="{{ $especialista->name }}">
                    @else
                        <i class="fa-solid fa-user"></i>
                    @endif
                </div>
                <div class="therapist-info">
                    <h3 class="therapist-name">{{ $especialista->name }}</h3>
                    <p class="therapist-specialty">{{ $especialista->employee->specialty ?? 'N/A' }}</p>
                </div>
                <div class="therapist-actions">
                    <a href="{{ route('chat.create', $especialista->id) }}" class="btn-contact">
                        <i class="fa-solid fa-comments"></i> Contactar
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <p>No hay terapeutas disponibles en este momento.</p>
        </div>
    @endif
</div>

