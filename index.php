<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Formulario Login</title>
        <link rel="stylesheet" href="css/estiloIndex.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="icons/bootstrap-icons.min.css">

    </head>
    <body>
        <div class="login border border-5 rounded-5">
             <div class="cajaIndex1 ">
            <img src="img/logo.png" heightalign="left" width="350" alt="">
            </div>
            <br>
            <form action="procesa.php" method="post">   
            <div class="cajaIndex2">
            <label class="fs-1 fw-bold text-body-dark"><i class="bi bi-people-fill"> </i> </label>
            <input type="text" name="user" id="user" required placeholder=" Usuario" >
            <br>
            <br>
            <label class="fs-1 fw-bold"><i class="bi bi-unlock-fill"></i>  </label>
            <input type="password" name="password" id="password"  placeholder=" Contraseña" required>
            <br>
            <br>
            <input class="btnAcceder" type="submit" value="Ingresar">
            <br>
            <br>

            </div>
                 
            </form>

        </div>
    </body>
</html>