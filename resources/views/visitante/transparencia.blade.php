@php
	use Illuminate\Support\Facades\Storage;
@endphp

<div class="contenedor-transparencia-unificado">

	@if($activeTab === 'informacion')
	<div id="tab-informacion" class="tab-pane active">
		<div class="transparencia-informacion">
			@if($contents->count() > 0)
				@foreach($contents as $content)
					@if($content->content_type === 'title')
						<h1 class="transparencia-titulo-principal">{{ $content->title ?? 'Sobre Clinica X' }}</h1>
					@elseif($content->content_type === 'subtitle1')
						<h2 class="transparencia-subtitulo">{{ $content->subtitle1 ?? '' }}</h2>
					@elseif($content->content_type === 'subtitle2')
						<h2 class="transparencia-subtitulo">{{ $content->subtitle2 ?? '' }}</h2>
					@elseif($content->content_type === 'paragraph')
						<div class="transparencia-contenido">
							<p>{{ $content->paragraph ?? '' }}</p>
						</div>
					@elseif($content->content_type === 'image' && $content->image_path)
						<div class="transparencia-imagen">
							<img src="{{ Storage::url($content->image_path) }}" alt="{{ $content->title ?? 'Imagen' }}" class="transparencia-img">
						</div>
					@endif
				@endforeach
			@else
				<div class="empty-state">
					<p>No hay información disponible en este momento.</p>
				</div>
			@endif
		</div>
	</div>
	@endif

	@if($activeTab === 'tratamientos')
	<div id="tab-tratamientos" class="tab-pane active">
		@if(isset($therapies) && $therapies->count() > 0)
			<div class="treatments-grid">
				@foreach($therapies as $therapy)
				<div class="treatment-card">
					<div class="treatment-card-content">
						@if($therapy->image_path)
							<div class="treatment-image-container">
								<img src="{{ Storage::url($therapy->image_path) }}" alt="{{ $therapy->name }}" class="treatment-image">
							</div>
						@endif
						<div class="treatment-text-content">
							<h4 class="treatment-name">{{ $therapy->name }}</h4>
							@if($therapy->description)
								<p class="treatment-description">{{ $therapy->description }}</p>
							@endif
						</div>
					</div>
				</div>
				@endforeach
			</div>
	@else
			<div class="empty-state">
				<p>No hay terapias disponibles.</p>
			</div>
		@endif
	</div>
	@endif
</div>


<style>
.contenedor-transparencia-unificado {
	padding: 20px;
}

.transparencia-header {
	text-align: center;
	margin-bottom: 30px;
}

.transparencia-header .titulo-seccion {
	margin: 0;
}

.transparencia-informacion {
	background: white;
	padding: 40px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	max-width: 900px;
	margin: 0 auto;
	text-align: center;
}

.transparencia-titulo-principal {
	font-size: 36px;
	font-weight: bold;
	color: #192a38;
	text-align: center;
	margin-bottom: 30px;
}

.transparencia-subtitulo {
	font-size: 24px;
	font-weight: 600;
	color: #3E5C76;
	margin-bottom: 15px;
	margin-top: 25px;
	text-align: center;
}

.transparencia-contenido {
	margin-top: 30px;
}

.transparencia-contenido p {
	font-size: 16px;
	line-height: 1.8;
	color: #333;
	text-align: center;
	margin: 0;
}

.transparencia-imagen {
	margin-top: 30px;
	margin-bottom: 30px;
	text-align: center;
}

.transparencia-img {
	max-width: 100%;
	height: auto;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.treatments-grid {
	display: flex;
	flex-direction: column;
	gap: 20px;
	max-width: 1000px;
	margin: 0 auto;
	align-items: center;
}

.treatment-card {
	background: white;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	transition: transform 0.2s, box-shadow 0.2s;
	overflow: hidden;
}

.treatment-card:hover {
	transform: translateY(-2px);
	box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.treatment-card-content {
	display: flex;
	flex-direction: row;
	align-items: center;
	justify-content: center;
	gap: 20px;
	padding: 20px;
}

.treatment-image-container {
	flex-shrink: 0;
	width: 200px;
	height: 200px;
	overflow: hidden;
	border-radius: 8px;
	background: #f5f5f5;
}

.treatment-image {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
}

.treatment-text-content {
	flex: 1;
	display: flex;
	flex-direction: column;
	min-width: 0;
	text-align: center;
}

.treatment-name {
	font-size: 20px;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 10px;
	margin-top: 0;
}

.treatment-description {
	color: #666;
	line-height: 1.6;
	margin: 0;
}

@media (max-width: 768px) {
	.treatment-card-content {
		flex-direction: column;
	}
	
	.treatment-image-container {
		width: 100%;
		height: 250px;
	}
}

.empty-state {
	background: white;
	padding: 40px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	text-align: center;
	color: #666;
}
</style>
