<div class="contenedor-perfil">
    <h2 class="titulo-perfil">Perfil de Usuario</h2>
    <div class="contenedor-foto-perfil">
        <h1 class="titulo1 titulo-foto-perfil">Foto de Perfil</h1>
        <div class="foto-perfil">
            @if($user->profile_image)
                <img src="{{ $user->profile_photo_url ?? asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}" class="foto-perfil1">
            @else
                <i class="fa-solid fa-user icono-perfil"></i>
            @endif
        </div>
        <div class="botones-perfil">
            <form action="{{ route('profile.delete.photo') }}" method="POST" style="display: inline;" id="delete-photo-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="boton-eliminar-fperfil" {{ !$user->profile_image ? 'disabled' : '' }}>Eliminar foto</button>
            </form>
            <form action="{{ route('profile.update.photo') }}" method="POST" enctype="multipart/form-data" style="display: inline;">
                @csrf
                @method('PUT')
                <input type="file" name="photo" id="photo-input" accept="image/*" style="display: none;" onchange="this.form.submit()">
                <button type="button" class="boton-agregar-fperfil" onclick="document.getElementById('photo-input').click()">Agregar foto</button>
            </form>
        </div>
    </div>
    <div class="contenedor-info-perfil">
        <h1 class="titulo1 titulo-info-perfil">Información del Perfil</h1>
        <div class="contenedor-texto cont-nombre-usuario">
            <p class="texto1 texto3 text-nombre-usuario">Usuario</p>
            <p class="texto2 texto3 input-nombre-usuario">{{ $user->name ?? 'N/A' }}</p>
        </div>
        <div class="contenedor-texto cont-id-usuario">
            <p class="texto1 texto3 text-id-usuario">ID</p>
            <p class="texto2 texto3 input-id-usuario">#{{ $user->id }}</p>
        </div>
        <div class="contenedor-texto cont-estado-usuario">
            <p class="texto1 texto3 text-estado-usuario">Estado</p>
            <p class="texto2 texto3 input-estado-usuario">
                @php
                    $statusLabel = match($user->status ?? 'active') {
                        'active' => 'Activo',
                        'inactive' => 'Inactivo',
                        'suspended' => 'Suspendido',
                        default => 'Activo',
                    };
                @endphp
                {{ $statusLabel }}
            </p>
        </div>
    </div>
    <form action="{{ route('profile.update.info') }}" method="POST" id="profile-form">
        @csrf
        @method('PUT')
        <div class="contenedor-info-personal">
            <h1 class="titulo1 titulo-info-personal">Información Personal</h1>
            @if($errors->any())
                <div style="color: red; margin-bottom: 1rem; padding: 10px; background: #ffe6e6; border-radius: 5px;">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            @if(session('status'))
                <div id="statusMessage" style="color: green; margin-bottom: 1rem; padding: 10px; background: #e6ffe6; border-radius: 5px;">
                    <p>{{ session('status') }}</p>
                </div>
            @endif
            <div class="contenedor-texto cont-nombre-completo">
                <p class="texto1 texto3 text-nombre-completo">Nombre Completo</p>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="" class="texto2 texto3 input-nombre-completo" required>
            </div>
            <div class="contenedor-texto cont-numero-telefonico">
                <p class="texto1 texto3 text-numero-telefono">Número telefónico</p>
                <input type="text" name="phone" id="phone-input-visitante" value="{{ old('phone', $user->phone ?? '') }}" placeholder="" class="texto2 texto3 input-numero-telefonico" inputmode="numeric" pattern="[0-9]*">
            </div>
            <div class="contenedor-texto cont-email-usuario">
                <p class="texto1 texto3 text-email-usuario">Correo Eléctronico</p>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="" class="texto2 texto3 input-email-usuario" required>
            </div>
        </div>
        <button type="submit" class="cambiar-datos-personales">Hacer cambios</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusMessage = document.getElementById('statusMessage');
    if (statusMessage) {
        setTimeout(function() {
            statusMessage.style.transition = 'opacity 0.5s';
            statusMessage.style.opacity = '0';
            setTimeout(function() {
                statusMessage.remove();
            }, 500);
        }, 3000);
    }
    
    // Validación del campo de teléfono
    const phoneInput = document.getElementById('phone-input-visitante');
    if (phoneInput) {
        // Prevenir entrada de letras mientras se escribe
        phoneInput.addEventListener('input', function(e) {
            // Remover cualquier carácter que no sea número
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        // Validar al presionar Enter
        phoneInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                // Verificar si hay letras en el valor actual
                if (/[a-zA-Z]/.test(this.value)) {
                    alert('Solo usar números para el número de teléfono');
                    this.focus();
                    this.select();
                } else {
                    // Si es válido, enviar el formulario
                    const form = this.closest('form');
                    if (form) {
                        form.submit();
                    }
                }
            }
        });
        
        // Prevenir pegar texto con letras
        phoneInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const numbersOnly = pastedText.replace(/[^0-9]/g, '');
            this.value = numbersOnly;
            if (pastedText !== numbersOnly) {
                alert('Solo usar números para el número de teléfono');
            }
        });
    }
});
</script>

