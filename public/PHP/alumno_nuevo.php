<?php
// Pantalla con el formulario para agregar un alumno.
// Los datos se envían a guardar_alumno.php, que los guarda en la base.

// Conexión a MySQL y configuración básica de la pantalla
include "includes/conexion.php";
// Si no hay sesión iniciada, manda al login y corta la página; también crea $usuario_id
include "includes/verificar_sesion.php";

// Número del curso al que se agrega el alumno (viene en la dirección: alumno_nuevo.php?curso=3).
// (int) lo convierte a número: así nadie puede meter texto raro en la dirección
$curso_id = (int) $_GET["curso"];

// Buscamos el nombre del curso para mostrarlo en el formulario
$sql = "SELECT nombre FROM cursos WHERE id = $curso_id";
$curso = mysqli_fetch_assoc(mysqli_query($conexion, $sql));

// Datos que usa includes/header.php: el título de la pestaña y la opción marcada del menú
$titulo = "Nuevo alumno";
$activo = "cursos";
// Dibuja la parte de arriba de la página (menú lateral)
include "includes/header.php";
?>

<!-- Encabezado de la página -->
<div class="page-head"><h2>Nuevo alumno</h2></div>

<!-- Al enviar el formulario, los datos viajan por POST a guardar_alumno.php -->
<form class="form-card" action="guardar_alumno.php" method="post">
    <!-- Cuadrícula de dos columnas con los campos -->
    <div class="form-grid">

        <!-- Nombre: "required" impide enviar el formulario vacío; soloLetras() (app.js) borra al instante
            lo que no sea letra o espacio, y pattern deja enviar solo letras -->
        <div class="field">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required
                oninput="soloLetras(this)"
                pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+"
                title="Ingresá solo letras y espacios">
        </div>

        <!-- DNI: solo números. Se controla en varias capas:
            - oninput: this.value.replace(/[^0-9]/g, '') borra al instante todo lo que no sea un dígito
            del 0 al 9 (también funciona al pegar)
            - inputmode="numeric": en el celular abre el teclado numérico
            - pattern="[0-9]{1,8}": el navegador solo deja enviar de 1 a 8 dígitos
            - maxlength="8": no deja escribir más de 8 caracteres
            - title: mensaje que se muestra si el DNI no cumple el pattern -->
        <div class="field">
            <label for="dni">DNI</label>
            <input
                type="text"
                id="dni"
                name="dni"
                maxlength="8"
                inputmode="numeric"
                pattern="[0-9]{1,8}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                title="Ingresá solo números y como máximo 8 dígitos">
        </div>

        <!-- Curso: solo se muestra, no se puede cambiar. Es el curso al que se está agregando el alumno.
            readonly deja el campo bloqueado; el número del curso viaja en el campo oculto curso_id. -->
        <div class="field">
            <label for="curso">Curso</label>
            <input type="text" id="curso" value="<?php echo $curso["nombre"]; ?>" readonly>
            <input type="hidden" name="curso_id" value="<?php echo $curso_id; ?>">
        </div>

        <!-- Correo del alumno: type="email" valida que tenga formato de correo -->
        <div class="field">
            <label for="correo_alumno">Correo del Alumno</label>
            <input type="email" id="correo_alumno" name="correo_alumno">
        </div>
    </div>

    <!-- Botones: Guardar envía el formulario; Cancelar vuelve a la lista de cursos -->
    <div class="btn-row">
        <button class="btn btn-primary">Guardar</button>
        <a class="btn btn-outline" href="cursos.php">Cancelar</a>
    </div>
</form>

<!-- Cierra la página (</main>, </body>, </html> y carga app.js) -->
<?php include "includes/footer.php"; ?>
