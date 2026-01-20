<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!--visitante 
personal perfil -->
    <div class="contenedor-perfil">
                    <h2 class="titulo-perfil">Perfil de Usuario</h2>
                    <div class="contenedor-foto-perfil">
                        <h1 class="titulo1 titulo-foto-perfil">Foto de Perfil</h1>
                        <div class="foto-perfil">
                            <img src="" alt="" class="foto-perfil1">
                            <i class="fa-solid fa-user icono-perfil"></i>
                        </div>
                        <div class="botones-perfil">
                            <button class="boton-eliminar-fperfil">Eliminar foto</button>
                            <button class="boton-agregar-fperfil">Agregar foto</button>
                        </div>
                    </div>
                    <div class="contenedor-info-perfil">
                        <h1 class="titulo1 titulo-info-perfil">Información del Perfil</h1>
                        <div class="contenedor-texto cont-nombre-usuario">
                            <p class="texto1 texto3 text-nombre-usuario">Usuario</p>
                            <p class="texto2 texto3 input-nombre-usuario">User</p>
                        </div>
                        <div class="contenedor-texto cont-id-usuario">
                            <p class="texto1 texto3 text-id-usuario">ID</p>
                            <p class="texto2 texto3 input-id-usuario">#</p>
                        </div>
                        <div class="contenedor-texto cont-estado-usuario">
                            <p class="texto1 texto3 text-estado-usuario">Estado</p>
                            <p class="texto2 texto3 input-estado-usuario">Activo</p>
                        </div>
                    </div>
                    <div class="contenedor-info-personal">
                        <h1 class="titulo1 titulo-info-personal">Información Personal</h1>
                        <div class="contenedor-texto cont-nombre-completo">
                            <p class="texto1 texto3 text-nombre-completo">Nombre Completo</p>
                            <input type="text" placeholder="User Name" class="texto2 texto3 input-nombre-completo">
                        </div>
                        <div class="contenedor-texto cont-numero-telefonico">
                            <p class="texto1 texto3 text-numero-telefono">Número telefónico</p>
                            <input type="text" placeholder="##########" class="texto2 texto3 input-numero-telefonico">
                        </div>
                        <div class="contenedor-texto cont-email-usuario">
                            <p class="texto1 texto3 text-email-usuario">Correo Eléctronico</p>
                            <input type="email" placeholder="example@gmail.com" class="texto2 texto3 input-email-usuario">
                        </div>
                        
                    </div>
                    <button class="cambiar-datos-personales">Hacer cambios</button>
                </div>
<!-- Tabla de pacientes guardados -->
 <div class="contenedor-pacientes-guardados">
                    <h1 class="titulo-pacientes">Pacientes Guardados</h1>
                    <table class="tabla-pacientes">
                        <thead class="tabla-head-pacientes">
                            <tr class="fila-head-pacientes">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Nombre</th>
                                <th class="col-edad">Edad</th>
                                <th class="col-estado">Estado</th>
                                <th class="col-tratamiento">Tratamiento</th>
                                <th class="col-historial">Historial</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-pacientes ultimo-td">
                            <tr class="fila-body-pacientes">
                                <td class="id-paciente">1</td>
                                <td class="nombre-paciente">Chidote Pa</td>
                                <td class="edad-paciente">30</td>
                                <td class="estado-paciente">Activo</td>
                                <td class="tratamiento-paciente">Tratamiento A </td>
                                <td class="historial-paciente">aqui ya que se ponga todo lo que se le ha hecho al paciente. Borras esto cuando termines de hacer esto.</td>
                                <td class="acciones-paciente">
                                    <button class="boton-ver-paciente">Ver</button>
                                    <button class="boton-eliminar-paciente">Eliminar</button>
                                    <button class="boton-descargar-paciente">Descargar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
<!--Consultar pacientes -->
<div class="contenedor-consultar-pacientes">
                    <h1 class="titulo-consultar-pacientes titulo2">Consultar Pacientes</h1>
                    <div class="buscar-pacientes">
                        <button class="buscar-paciente-button">
                            <i class="fa-solid fa-search buscar-paciente-icon"></i>
                        </button>
                        <input type="text" class="buscar-paciente-input" placeholder="Buscar">
                        <button class="buscar-paciente-cancel">
                            <i class="fa-solid fa-times buscar-paciente-icon"></i>
                        </button>
                    </div>
                    <table class="tabla-consultar-pacientes">
                        <thead class="tabla-head-consultar-pacientes">
                            <tr class="fila-head-consultar-pacientes">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Nombre</th>
                                <th class="col-edad">Edad</th>
                                <th class="col-estado">Estado</th>
                                <th class="col-tratamiento">Tratamiento</th>
                                <th class="col-historial">Historial</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-consultar-pacientes">
                            <tr class="fila-body-consultar-pacientes ultimo-td">
                                <td class="id-paciente">1</td>
                                <td class="nombre-paciente">Juan Perez</td>
                                <td class="edad-paciente">30</td>
                                <td class="estado-paciente">Estable</td>
                                <td class="tratamiento-paciente">Medicamento A</td>
                                <td class="historial-paciente">Los usuarios no se muestra ninguno y solo se muestra el que tenga coincidencia cuando se busque</td>
                                <td class="acciones-paciente">
                                    <button class="boton-guardar-paciente">Guardar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Consultar terapeutas -->
                 <div class="contenedor-consultar-terapeutas">
                    <h1 class="titulo-consultar-terapeutas titulo2">Consultar Terapeutas</h1>
                    <div class="buscar-terapeutas">
                        <button class="buscar-terapeuta-button">
                            <i class="fa-solid fa-search buscar-terapeuta-icon"></i>
                        </button>
                        <input type="text" class="buscar-terapeuta-input" placeholder="Buscar">
                        <button class="buscar-terapeuta-cancel">
                            <i class="fa-solid fa-times buscar-terapeuta-icon"></i>
                        </button>
                    </div>
                    <table class="tabla-consultar-terapeutas">
                        <thead class="tabla-head-consultar-terapeutas">
                            <tr class="fila-head-consultar-terapeutas">
                                <th class="col-foto">Foto</th>
                                <th class="col-perfil">Perfil</th>
                                <th class="col-especialidad">Especialidad</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-consultar-terapeutas">
                            <tr class="fila-body-consultar-terapeutas ultimo-td">
                                <td class="foto-terapeuta"><img src="https://media.gettyimages.com/id/82144387/photo/mature-doctor-pointing-portrait.jpg?s=612x612&w=0&k=20&c=5goykcF9x8aDr3lc6U5-Ncj5H81NFkv4eBCIIo4mObM=" alt="" class="foto-terapeuta-img"></td>
                                <td class="nombre-terapeuta">Juan Chidote</td>
                                <td class="especialidad-terapeuta">Psicología</td>
                                <td class="acciones-terapeuta">
                                    <button class="boton-contactar-terapeuta">Contactar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Sobre el hospital -->
                 <div class="contenedor-sobre-hospital">
                    <h1 class="titulo-sobre-hospital titulo2">Sobre Clinica X</h1>
                    <h1 class="titulo-sobre-hospital titulo3">Subtitulo 1</h1>
                    <h1 class="titulo-sobre-hospital titulo4">Subtitulo 2</h1>
                    <p class="texto-sobre-hospital texto4">
                        Bienvenido a Clinica X, un centro de salud dedicado a brindar atención médica de calidad a nuestra comunidad. 
                        Nuestro equipo de profesionales está comprometido con el bienestar de nuestros pacientes, ofreciendo una amplia gama 
                        de servicios médicos y terapéuticos. En Clinica X, valoramos la transparencia, la empatía y la excelencia en cada 
                        interacción. Estamos aquí para apoyarte en tu camino hacia una vida más saludable.
                    </p>
                    <img src="https://i.imgflip.com/2/4znmnh.jpg" alt="" class="imagen-sobre-hospital">
                    <p class="texto-sobre-hospital texto4">
                        Esto debe poder ser modificable por el Admin pa.
                    </p>
                </div>
                <!-- Terapias -->
                 <div class="contenedor-terapias">
                    <h1 class="titulo-terapias titulo2">Terapias Disponibles</h1>
                    <div class="terapia-disponible">
                        <h1 class="nombre-terapia">Masaje de Cholla</h1>
                        <div class="contenedor-foto-terapias">
                            <img src="https://i.ytimg.com/vi/eoAKo2fZ5gg/hqdefault.jpg" alt="" class="foto-terapia">
                            <div class="contenedor-descripcion-terapia">
                                <p class="descripcion-terapia texto4">Un masaje bien chidote en la cholla, perfecta si tienes una resbaladilla de piojos pa. Este tambien debe poder ser editable por el admin, que pueda poner tantos como el quiera. Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Chat -->
                <div class="contenedor-contacto">
                    <h1 class="titulo-contacto titulo2">Chat directo con los Administradores</h1>
                    <div class="contenedor-chats">
                        <div class="chats-disponibles">
                            <button class="contacto-chat">
                                <img src="https://media.istockphoto.com/id/511065538/photo/small-tux-toy-at-blurred-notebook-background.jpg?s=612x612&w=0&k=20&c=HvQgkSmd-UiHGlp0acUF0HFFiK-r_Up7t9Kzq2SLrEw=" alt="" class="imagen-contacto">
                                <p class="nombre-contacto">Administrador Chidote</p>
                            </button>
                        </div>
                        <div class="chat">
                            <div class="contenedor-mensajes">
                                <div class="mensaje-recibido">
                                    <p class="texto3">Contacto directo con los admins del sistema</p>
                                </div>
                            </div>
                            <div class="contenedor-mandar-mensaje">
                                <input type="text" class="input-mensaje" placeholder="Escribe tu mensaje...">
                                <button class="boton-enviar-mensaje"><i class="fa-solid fa-paper-plane enviar-icono"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Soporte-->
                 <div class="contenedor-soporte">
                    <h1 class="titulo-soporte titulo2">Soporte y Ayuda</h1>
                    <i class="fa-solid fa-headset icon-soporte"></i>
                    <p class="texto-soporte texto3">Si necesitas ayuda o tienes alguna pregunta, no dudes en contactarnos a través de los siguientes medios:</p>
                    <div class="lista-soporte">
                        <div class="soporte-email">
                            <p class="soporte-email-text"><i class="fa-solid fa-message"></i> Correo Electrónico <i class="fa-solid fa-message"></i></p>
                            <p class="soporte-email-contact">soporte@clinicaX.com</p>
                        </div>
                        <div class="soporte-telefono">
                            <p class="soporte-telefono-text"> <i class="fa-solid fa-phone"></i>Teléfono <i class="fa-solid fa-phone"></i></p>
                            <p class="soporte-telefono-contact">+1 234 567 890</p>
                        </div>
                    </div>
                </div>
        <!-- Terapeutas
        Ver Pacientes-->
        <div class="contenedor-pacientes-activos">
                    <h1 class="titulo-pacientes titulo2">Lista de Pacientes Activos</h1>
                    <div class="acciones-tabla-pacientes">
                        <div class="contenedor-buscar-pacientes">
                            <div class="buscar-pacientes">
                                <button class="buscar-paciente-button">
                                    <i class="fa-solid fa-search buscar-paciente-icon"></i>
                                </button>
                                <input type="text" class="buscar-paciente-input" placeholder="Buscar">
                                <button class="buscar-paciente-cancel">
                                    <i class="fa-solid fa-times buscar-paciente-icon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="descargar-lista-pacientes">
                            <button class="descargar-lista-pacientes-button">
                                <i class="fa-solid fa-download descargar-pacientes-icon"></i>
                                Descargar Lista actual
                            </button>
                        </div>
                    </div>
                    
                    <table class="tabla-pacientes">
                        <thead class="tabla-head-pacientes">
                            <tr class="fila-head-pacientes">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Nombre</th>
                                <th class="col-estado">Estado</th>
                                <th class="col-tratamiento">Tratamiento</th>
                                <th class="col-historial">Historial</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-pacientes ultimo-td">
                            <tr class="fila-body-pacientes">
                                <td class="id-paciente">1</td>
                                <td class="nombre-paciente">Chidote Pa</td>
                                <td class="estado-paciente">Activo</td>
                                <td class="tratamiento-paciente">Tratamiento A </td>
                                <td class="historial-paciente">aqui ya que se ponga todo lo que se le ha hecho al paciente. Borras esto cuando termines de hacer esto.</td>
                                <td class="acciones-paciente">
                                    <button class="boton-ver-paciente">Ver</button>
                                    <button class="boton-descargar-paciente">Descargar</button>
                                    <button class="boton-bajar-paciente">Bajar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pacientes dados de baja -->
                 <div class="contenedor-pacientes-activos">
                    <h1 class="titulo-pacientes titulo2">Lista de Pacientes Dados de Baja</h1>
                    <div class="acciones-tabla-pacientes">
                        <div class="contenedor-buscar-pacientes">
                            <div class="buscar-pacientes">
                                <button class="buscar-paciente-button">
                                    <i class="fa-solid fa-search buscar-paciente-icon"></i>
                                </button>
                                <input type="text" class="buscar-paciente-input" placeholder="Buscar">
                                <button class="buscar-paciente-cancel">
                                    <i class="fa-solid fa-times buscar-paciente-icon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="descargar-lista-pacientes">
                            <button class="descargar-lista-pacientes-button">
                                <i class="fa-solid fa-download descargar-pacientes-icon"></i>
                                Descargar Lista actual
                            </button>
                        </div>
                    </div>
                    
                    <table class="tabla-pacientes">
                        <thead class="tabla-head-pacientes">
                            <tr class="fila-head-pacientes">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Nombre</th>
                                <th class="col-tratamiento">Tratamiento</th>
                                <th class="col-historial">Historial</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-pacientes ultimo-td">
                            <tr class="fila-body-pacientes">
                                <td class="id-paciente">1</td>
                                <td class="nombre-paciente">Chidote Pa</td>
                                <td class="tratamiento-paciente">Tratamiento A </td>
                                <td class="historial-paciente">aqui ya que se ponga todo lo que se le ha hecho al paciente. Borras esto cuando termines de hacer esto.</td>
                                <td class="acciones-paciente">
                                    <button class="boton-ver-paciente">Ver</button>
                                    <button class="boton-descargar-paciente">Descargar</button>
                                    <button class="boton-alta-paciente">Alta</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
<!--Formulario registro de paciente -->
<div class="contenedor-registrar-paciente">
                    <h1 class="titulo-registrar-paciente titulo2">Registrar Paciente</h1>
                    <form action="" method="POST" class="formulario-registrar-paciente">
        
                        <fieldset>
                            <h2 class="titulo3">Datos Administrativos y de Identificación</h2>

                            <p class="container-formulario">
                                <label for="nombre_completo" class="texto-apoyo-formulario">Nombre Completo:</label>
                                <input type="text" id="nombre_completo" name="nombre_completo" class="entrada-formulario" required>
                            </p>

                            <p class="container-formulario">
                                <label for="edad" class="texto-apoyo-formulario">Edad:</label>
                                <input type="number" id="edad" name="edad" min="60" class="entrada-formulario" required>
                            </p>

                            <p class="container-formulario">
                                <label for="sexo" class="texto-apoyo-formulario">Sexo:</label>
                                <select id="sexo" name="sexo" class="entrada-formulario" required>
                                    <option value="">Seleccione...</option>
                                    <option value="femenino">Femenino</option>
                                    <option value="masculino">Masculino</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </p>

                            <p class="container-formulario">
                                <label for="nacionalidad" class="texto-apoyo-formulario">Nacionalidad:</label>
                                <input type="text" id="nacionalidad" name="nacionalidad" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="estado_civil" class="texto-apoyo-formulario">Estado Civil:</label>
                                <input type="text" id="estado_civil" name="estado_civil" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="ocupacion" class="texto-apoyo-formulario">Ocupación (Previa o Actual):</label>
                                <input type="text" id="ocupacion" name="ocupacion" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="religión" class="texto-apoyo-formulario">Religión (Opcional):</label>
                                <input type="text" id="religión" name="religión" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="domicilio" class="texto-apoyo-formulario">Domicilio Actual:</label>
                                <textarea id="domicilio" name="domicilio" rows="3" class="entrada-formulario" required></textarea>
                            </p>

                            <p class="container-formulario">
                                <label for="telefono" class="texto-apoyo-formulario">Teléfono de Contacto:</label>
                                <input type="tel" id="telefono" name="telefono" class="entrada-formulario" required>
                            </p>
                        </fieldset>

                        <fieldset>
                            <h2 class="titulo3">Datos del Responsable o Tutor Legal</h2>

                            <p class="container-formulario">
                                <label for="nombre_responsable" class="texto-apoyo-formulario">Nombre del Responsable:</label>
                                <input type="text" id="nombre_responsable" name="nombre_responsable" class="entrada-formulario" required>
                            </p>

                            <p class="container-formulario">
                                <label for="parentesco" class="texto-apoyo-formulario">Parentesco con el Paciente:</label>
                                <input type="text" id="parentesco" name="parentesco" class="entrada-formulario" required>
                            </p>
                            <p class="container-formulario">
                                <label for="domicilio" class="texto-apoyo-formulario">Domicilio Actual:</label>
                                <textarea id="domicilio" name="domicilio-responsable" rows="3" class="entrada-formulario" required></textarea>
                            </p>
                            <p class="container-formulario">
                                <label for="contacto_responsable" class="texto-apoyo-formulario">Correo Electrónico:</label>
                                <input type="email" id="contacto_responsable" name="email_responsable" class="entrada-formulario" required>
                            </p>
                            <p class="container-formulario">
                                <label for="telefono_contacto_responsable" class="texto-apoyo-formulario">Teléfono:</label>
                                <input type="tel" id="telefono_contacto_responsable" name="telefono_contacto_responsable" class="entrada-formulario" required>
                            </p>
                            
                        </fieldset>

                        <fieldset>
                            <h2 class="titulo3">Datos Médicos y de Salud (Historia Clínica)</h2>

                            <h3 class="titulo4">Padecimiento Actual</h3>
                            <p class="container-formulario">
                                <label for="motivo_ingreso" class="texto-apoyo-formulario">Motivo Principal del Ingreso/Consulta:</label>
                                <textarea id="motivo_ingreso" name="motivo_ingreso" rows="4" class="entrada-formulario" required></textarea>
                            </p>

                            <h3 class="titulo4">Antecedentes Personales Patológicos</h3>
                            <p class="container-formulario">
                                <label for="enfermedades_cronicas" class="texto-apoyo-formulario">Enfermedades Crónicas (Diabetes, Hipertensión, etc.):</label>
                                <textarea id="enfermedades_cronicas" name="enfermedades_cronicas" rows="3" class="entrada-formulario"></textarea>
                            </p>
                            <p class="container-formulario">
                                <label for="cirugias_previas" class="texto-apoyo-formulario">Cirugías Previas:</label>
                                <input type="text" id="cirugias_previas" name="cirugias_previas" class="entrada-formulario">
                            </p>
                            <p class="container-formulario">
                                <label for="alergias" class="texto-apoyo-formulario">Alergias Conocidas:</label>
                                <input type="text" id="alergias" name="alergias" class="entrada-formulario">
                            </p>
                            <p class="container-formulario">
                                <label for="medicamentos_actuales" class="texto-apoyo-formulario">Medicamentos Actuales y Dosis:</label>
                                <textarea id="medicamentos_actuales" name="medicamentos_actuales" rows="3" class="entrada-formulario"></textarea>
                            </p>
                            <p class="container-formulario">
                                <label for="antecedentes_psiquiatricos" class="texto-apoyo-formulario">Antecedentes Psiquiátricos / Salud Mental:</label>
                                <textarea id="antecedentes_psiquiatricos" name="antecedentes_psiquiatricos" rows="3" class="entrada-formulario"></textarea>
                            </p>

                            <h3 class="titulo4">Antecedentes Heredofamiliares</h3>
                            <p class="container-formulario">
                                <label for="enfermedades_familiares" class="texto-apoyo-formulario">Enfermedades Relevantes en Familiares Directos:</label>
                                <textarea id="enfermedades_familiares" name="enfermedades_familiares" rows="3" class="entrada-formulario"></textarea>
                            </p>

                        </fieldset>
                        <fieldset>
                            <h2 class="titulo3">Tipo de Ingreso</h2>
                            <div class="contenedor-opciones-ingreso">
                                <div class="tipo-ingreso contenido-ingreso-voluntario">
                                    <label for="ingreso" class="ingreso-voluntario ingreso-text">Ingreso Voluntario:</label>
                                    <input type="checkbox" id="ingreso" name="tipo_ingreso" value="voluntario" class="ingreso-check">
                                    <h2 class="texto-aviso">Al seleccionar esta casilla se da por hecho que ya se tiene en el poder la solicitud firmada por los involucrados.</h2>
                                </div>

                                <div class="tipo-ingreso contenido-ingreso-involuntario">
                                    <label for="ingreso" class="ingreso-involuntario ingreso-text">Ingreso Involuntario:</label>
                                    <input type="checkbox" id="ingreso" name="tipo_ingreso" value="involuntario" class="ingreso-check">
                                    <h2 class="texto-aviso">Al seleccionar esta casilla se da por hecho que ya se tiene en el poder la orden judicial/médica correspondiente para el ingreso de la persona.</h2>
                                </div>
                            </div>
                            
                        </fieldset>
                    </form>
                    <div class="container-botones">
                        <button type="submit" class="boton-formulario boton-enviar">Enviar Registro</button>
                        <button type="reset" class="boton-formulario boton-limpiar">Limpiar Formulario</button>
                    </div>
                </div>
<!-- Perfil Profesional -->
 <div class="contenedor-perfil-profesional">
                    <h1 class="titulo-perfil-profesional titulo2">Perfil Profesional</h1>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-info-perfil">Indentificación Personal</h1>
                        <div class="contenedor-texto cont-nombre-profesional">
                            <p class="texto1 texto3 text-nombre-profesional">Nombre Completo</p>
                            <p class="texto2 texto3 input-nombre-profesional">Hermela Mamas</p>
                        </div>
                        <div class="contenedor-texto cont-especialidad-profesional">
                            <p class="texto1 texto3 text-especialidad-profesional">Especialidad</p>
                            <p class="texto2 texto3 input-especialidad-profesional">Manosear morras</p>
                        </div>
                        <div class="contenedor-texto cont-cedula-profesional">
                            <p class="texto1 texto3 text-cedula-profesional">Cédula Profesional</p>
                            <p class="texto2 texto3 input-cedula-profesional">#</p>
                        </div>
                        <div class="contenedor-texto cont-rfc-profesional">
                            <p class="texto1 texto3 text-rfc-profesional">RFC</p>
                            <p class="texto2 texto3 input-rfc-profesional">#</p>
                        </div>
                        <div class="contenedor-texto cont-curp-profesional">
                            <p class="texto1 texto3 text-curp-profesional">CURP</p>
                            <p class="texto2 texto3 input-curp-profesional">#</p>
                        </div>
                    </div>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-formacion-academica">Formación Académica</h1>
                        <div class="contenedor-texto">
                            <p class="texto1 texto3 text-grado-academico">Grado Máximo de Estudios</p>
                            <p class="texto2 texto3 input-grado_academico">Prepa Abierta</p>
                        </div>
                        <div class="contenedor-texto">
                            <p class="texto1 texto3 text-anio-titulacion">Año de Titulación</p>
                            <p class="texto2 texto3 input-anio_titulacion">1713</p>
                        </div>
                        <div class="contenedor-texto">
                            <p class="texto1 texto3 text-postgrados-certificaciones">Postgrados y Certificaciones</p>
                            <p class="texto2 texto3 input-postgrados_certificaciones">Certificación en agarrar pitos</p>
                        </div>
                    </div>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-informacion-contacto">Experiencia y trayectoria</h1>
                        <div class="contenedor-texto cont-anios-experiencia">
                            <p class="texto1 texto3 text-anios-experiencia">Años de Experiencia</p>
                            <p class="texto2 texto3 input-anios_experiencia">13 años</p>
                        </div>
                        <div class="contenedor-texto cont-experiencia-especifica">
                            <p class="texto1 texto3 text-experiencia-especifica">Experiencia Específica</p>
                            <p class="texto2 texto3 input-experiencia-especifica">Ser un viejo cochino ou yeah</p>
                        </div>
                        <div class="contenedor-texto cont-enfoque-terapeutico">
                            <p class="texto1 texto3 text-enfoque-terapeutico">Enfoque Terapéutico</p>
                            <p class="texto2 texto3 input-enfoque_terapeutico">Terapia de grupo</p>
                        </div>
                        <div class="contenedor-texto cont-publicaciones-investigaciones">
                            <p class="texto1 texto3 text-publicaciones-investigaciones">Publicaciones e Investigaciones</p>
                            <p class="texto2 texto3 input-publicaciones_investigaciones">Apoyo con experiencias para el libro "Kamasutra"</p>
                        </div>
                    </div>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-informacion-contacto">Disponibilidad y Contacto Hospitalario</h1>
                        <div class="contenedor-texto cont-horario-atencion">
                            <p class="texto1 texto3 text-horario-atencion">Horario de Consulta</p>
                            <p class="texto2 texto3 input-horario-atencion">Lunes a Viernes, 9:00 AM - 5:00 PM</p>
                        </div>
                        <div class="contenedor-texto cont-ubicacion-hospitalaria">
                            <p class="texto1 texto3 text-ubicacion-hospitalaria">Ubicación de Consultorio/Área</p>
                            <p class="texto2 texto3 input-ubicacion-hospitalaria">Av. Siempre Viva 742, Springfield</p>
                        </div>
                        <div class="contenedor-texto cont-numero-empleado">
                            <p class="texto1 texto3 text-numero-empleado">Número de Empleado</p>
                            <p class="texto2 texto3 input-numero-empleado">12345</p>
                        </div>
                    </div>
                </div>
                <!-- Administrador
                 consultar usuarios-->
                 <div class="contenedor-pacientes-activos">
                    <h1 class="titulo-pacientes titulo2">Lista de Usuarios</h1>
                    <div class="acciones-tabla-pacientes">
                        <div class="contenedor-buscar-pacientes">
                            <div class="buscar-pacientes">
                                <button class="buscar-paciente-button">
                                    <i class="fa-solid fa-search buscar-paciente-icon"></i>
                                </button>
                                <input type="text" class="buscar-paciente-input" placeholder="Buscar">
                                <button class="buscar-paciente-cancel">
                                    <i class="fa-solid fa-times buscar-paciente-icon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="descargar-lista-pacientes">
                            <button class="descargar-lista-pacientes-button">
                                <i class="fa-solid fa-download descargar-pacientes-icon"></i>
                                Descargar Lista actual
                            </button>
                        </div>
                    </div>
                    
                    <table class="tabla-pacientes">
                        <thead class="tabla-head-pacientes">
                            <tr class="fila-head-pacientes">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Usuario</th>
                                <th class="col-diagnostico">Rol</th>
                                <th class="col-tratamiento">Estado</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-pacientes ultimo-td">
                            <tr class="fila-body-pacientes">
                                <td class="id-paciente">1</td>
                                <td class="nombre-paciente">Usuario x</td>
                                <td class="diagnostico-paciente">Visitante</td>
                                <td class="tratamiento-paciente">Activo</td>
                                <td class="acciones-paciente">
                                    <button class="boton-ver-paciente" title="Ver">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <button class="boton-descargar-paciente" title="Descargar">
                                        <i class="fa-solid fa-download"></i>
                                    </button>
                                    <button class="boton-desactivar-paciente" title="Desactivar">
                                        <i class="fa-solid fa-power-off"></i>
                                    </button>
                                    <button class="boton-rol-paciente" title="Cambiar Rol">
                                        <i class="fa-solid fa-user-gear"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
<!-- Usuarios Activos-->
 <div class="contenedor-Usuarios-activos">
                    <h1 class="titulo-usuarios titulo2">Usuarios Activos</h1>
                    <div class="acciones-tabla-usuarios">
                        <div class="contenedor-buscar-usuarios">
                            <div class="buscar-usuarios">
                                <button class="buscar-usuario-button">
                                    <i class="fa-solid fa-search buscar-usuario-icon"></i>
                                </button>
                                <input type="text" class="buscar-usuario-input" placeholder="Buscar">
                                <button class="buscar-usuario-cancel">
                                    <i class="fa-solid fa-times buscar-usuario-icon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="descargar-lista-usuarios">
                            <button class="descargar-lista-usuarios-button">
                                <i class="fa-solid fa-download descargar-usuarios-icon"></i>
                                Descargar Lista actual
                            </button>
                        </div>
                    </div>

                    <table class="tabla-usuarios">
                        <thead class="tabla-head-usuarios">
                            <tr class="fila-head-usuarios">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Usuario</th>
                                <th class="col-diagnostico">Rol</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-usuarios ultimo-td">
                            <tr class="fila-body-usuarios">
                                <td class="id-usuario">1</td>
                                <td class="nombre-usuario">dr. Mela Mamas</td>
                                <td class="diagnostico-usuario">Visitante</td>
                                <td class="acciones-usuario">
                                    <button class="boton-desactivar-usuario" title="Desactivar">
                                        <i class="fa-solid fa-power-off"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- editar informacion-->
                 <div class="contenedor-editar-informacion">
                    <h1 class="titulo2 titulo-editar-informacion">Editar Información al público</h1>
                    <p class="texto3">Este apartado te permite editar lo que el usuario con rol visitante vea en la sección acerca del Hospital.</p>
                    <div class="agregar-informacion">
                        <button class="boton-agregar boton-agregar-titulo">Agregar Titulo</button>
                        <button class="boton-agregar boton-agregar-subtitulo1">Agregar Subtitulo de tipo 1</button>
                        <button class="boton-agregar boton-agregar-subtitulo2">Agregar Subtitulo de tipo 2</button>
                        <button class="boton-agregar boton-agregar-parrafo">Agregar Párrafo</button>
                        <button class="boton-agregar boton-agregar-imagen">Agregar Imagen</button>
                    </div>
                    <form action="#" class="form-editar-informacion">
                        <div class="area-agregar-información area-agregar-titulo">
                            <label for="titulo" class="texto-agregar-informacion">Titulo:</label>
                            <input type="text" name="titulo" id="titulo" class="input-agregar-informacion input-agregar-titulo">
                        </div>
                        <div class="area-agregar-información area-agregar-subtitulo1">
                            <label for="subtitulo1" class="texto-agregar-informacion">Subtitulo tipo 1:</label>
                            <input type="text" name="subtitulo1" id="subtitulo1" class="input-agregar-informacion input-agregar-subtitulo1">
                        </div>
                        <div class="area-agregar-información area-agregar-subtitulo2">
                            <label for="subtitulo2" class="texto-agregar-informacion">Subtitulo tipo 2:</label>
                            <input type="text" name="subtitulo2" id="subtitulo2" class="input-agregar-informacion input-agregar-subtitulo2">
                        </div>
                        <div class="area-agregar-información area-agregar-parrafo">
                            <label for="parrafo" class="texto-agregar-informacion">Párrafo:</label>
                            <textarea name="parrafo" id="parrafo" class="input-agregar-informacion input-agregar-parrafo"></textarea>
                        </div>
                        <div class="area-agregar-información area-agregar-imagen">
                            <label for="imagen" class="texto-agregar-informacion">Imagen:</label>
                            <input type="file" name="imagen" id="imagen" class="input-agregar-informacion input-agregar-imagen">
                        </div>
                    </form>
                    <button type="submit" class="boton-guardar-cambios">Guardar Cambios</button>
                </div>
<!-- Editar Terapias-->
 <div class="contenedor-editar-informacion">
                    <h1 class="titulo2 titulo-editar-informacion">Editar Terapias</h1>
                    <p class="texto3">Este apartado te permite editar las terapias que el usuario con rol visitante puede ver.</p>
                    <div class="agregar-informacion">
                        <button class="boton-agregar boton-agregar-terapia">Agregar Terapia</button>
                    </div>
                    <form action="#" class="form-editar-informacion">
                        <div class="espacio-agregar-terapia">
                            <h1 class="titulo-agregar-terapia">Terapia:</h1>
                            <div class="area-agregar-información area-agregar-nombre">
                                <label for="titulo" class="texto-agregar-informacion">Nombre:</label>
                                <input type="text" name="titulo" id="titulo" class="input-agregar-informacion input-agregar-titulo">
                            </div>
                            <div class="area-agregar-información area-agregar-imagen">
                                <label for="imagen" class="texto-agregar-informacion">Imagen:</label>
                                <input type="file" name="imagen" id="imagen" class="input-agregar-informacion input-agregar-imagen">
                            </div>
                            <div class="area-agregar-información area-agregar-descripcion">
                                <label for="descripcion" class="texto-agregar-informacion">Descripción:</label>
                                <textarea name="descripcion" id="descripcion" class="input-agregar-informacion input-agregar-descripcion"></textarea>
                            </div>
                        </div>
                    </form>
                    <button type="submit" class="boton-guardar-cambios">Guardar Cambios</button>
                </div>

</body>
</html>