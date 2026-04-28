<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <!--en google busca font awesome cdn version 6.4.0-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--agregale el estilo css-->
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <!--aqui vas a declarar el nombre de la imagen que vas a utilizar como logo-->
<form method="post" autocomplete="off">
    <img src="logo1.png" alt="logo">

    <div class="input-group"> 
<!--aqui puedes econtrar iconos font awesome https://fontawesome.com/v4/icons-->

<div class="input-container"> 
    <input type="text" name="name" placeholder="Nombre">
    <i class="fa-solid fa-user"></i>
</div>

<div class="input-container"> 
    <input type="tel" name="phone" placeholder="Telefono">
    <i class="fa-solid fa-phone"></i>
</div>

<div class="input-container"> 
    <input type="text" name="student_id" placeholder="Matricula estudiante">
    <i class="fa-solid fa-id-card"></i>
</div>

<div class="input-container"> 
    <input type="date" name="calendar">
    <i class="fa-solid fa-calendar-days"></i>
</div>

<div class="input-container"> 
    <input type="time" name="clock">
    <i class="fa-solid fa-clock"></i>
</div>

    <a href="#">Enviar Registro</a>
    <input name="sent" type="submit" class="btn" value="Enviar">
  
            </div>
        </form>        
<?php
       include("send.php");
?>

        </body>

</html>
