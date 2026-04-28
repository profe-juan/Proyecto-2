<?php
include("conexion.php");

if (isset($_POST['send'])) {

    if (
        strlen($_POST['name']) >= 1 &&
        strlen($_POST['phone']) >= 1 &&
        strlen($_POST['student_id']) >= 1 &&
        strlen($_POST['calendar']) >= 1 &&
        strlen($_POST['clock']) >= 1
    ) {

        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $student_id = trim($_POST['student_id']);
        $calendar = trim($_POST['calendar']);
        $clock = trim($_POST['clock']);

        $consulta = "INSERT INTO datos(nombre, telefono, matricula, fecha, hora) 
                     VALUES ('$name', '$phone', '$student_id', '$calendar', '$clock')";

        $resultado = mysqli_query($conex, $consulta);

        if ($resultado) {
            ?>
            <h3 class="success">Tu información se ha enviado correctamente</h3>
            <?php
        } else {
            ?>
            <h3 class="error">Ocurrió un error</h3>
            <?php
        }

    } else {
        ?>
        <h3 class="error">Llena todos los campos</h3>
        <?php
    }
}
?>