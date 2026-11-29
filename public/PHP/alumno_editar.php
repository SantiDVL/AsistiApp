<?php
// Pantalla con el formulario para editar un alumno que ya existe.
// Los datos se envían a actualizar_alumno.php, que los guarda en la base.

// Conexión a MySQL y funciones comunes (mostrar_error)
include "includes/conexion.php";
// Si no hay sesión iniciada, manda al login; también crea $usuario_id
include "includes/verificar_sesion.php";

// Número de alumno que viene en la dirección (alumno_editar.php?id=5).
// (int) lo convierte a número para que nadie pueda meter texto raro.
$id = (int) $_GET["id"];

// Buscamos al alumno y el nombre de su curso.
// INNER JOIN une cada alumno con su curso; AS curso_nombre le da nombre a ese dato.
$sql = "SELECT alumnos.*, cursos.nombre AS curso_nombre
        FROM alumnos
        INNER JOIN cursos ON cursos.id = alumnos.curso_id
        WHERE alumnos.id = $id";
// Guardamos los datos del alumno en un array: $alumno["nombre"], $alumno["dni"], $alumno["curso_nombre"], etc.
$alumno = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

// Datos que usa includes/header.php: título de la pestaña y opción marcada del menú
$titulo = "Editar alumno";
$activo = "cursos";
include "includes/header.php";
?>

<!-- Encabezado de la página -->
<div class="page-head"><h2>Editar alumno</h2></div>

<!-- Al enviar, los datos viajan por POST a actualizar_alumno.php -->
<form class="form-card" action="actualizar_alumno.php" method="post">
    <!-- Campo oculto: lleva el número del alumno para que actualizar_alumno.php sepa a cuál modificar -->
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div class="form-grid">
        <!-- Nombre: value= muestra el nombre actual; "required" impide dejarlo vacío -->
        <div class="field">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $alumno["nombre"]; ?>" required
                oninput="soloLetras(this)"
                pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+"
                title="Ingresá solo letras y espacios">
        </div>

        <!-- DNI: solo números (mismas reglas que en alumno_nuevo.php):
            - oninput="soloNumeros(this)" borra al instante lo que no sea número (app.js)
            - inputmode="numeric" abre el teclado numérico en el celular
            - pattern y maxlength limitan a 1 a 8 dígitos
            - title es el mensaje si no cumple -->
        <div class="field">
            <label for="dni">DNI</label>
            <input type="text" id="dni" name="dni" value="<?php echo $alumno["dni"]; ?>"
                oninput="soloNumeros(this)"
                inputmode="numeric" pattern="[0-9]{1,8}" maxlength="8"
                title="Ingresá solo números y como máximo 8 dígitos">
        </div>

        <!-- Curso: solo se muestra, no se puede cambiar. Es el curso en el que está el alumno.
            readonly deja el campo bloqueado; como no se modifica, no hace falta enviarlo. -->
        <div class="field">
            <label for="curso">Curso</label>
            <input type="text" id="curso" value="<?php echo $alumno["curso_nombre"]; ?>" readonly>
        </div>

        <!-- Correo del alumno, con el valor actual -->
        <div class="field">
            <label for="correo_alumno">Correo del alumno</label>
            <input type="email" id="correo_alumno" name="correo_alumno" value="<?php echo $alumno["correo_alumno"]; ?>">
        </div>
    </div>

    <!-- Guardar envía el formulario; Cancelar vuelve al perfil del alumno sin cambiar nada -->
    <div class="btn-row">
        <button class="btn btn-primary">Guardar</button>
        <a class="btn btn-outline" href="alumno.php?id=<?php echo $id; ?>">Cancelar</a>
    </div>
</form>

<?php include "includes/footer.php"; ?>
