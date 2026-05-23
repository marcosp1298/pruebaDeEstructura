<nav>
      <?php
      $rol = $_SESSION['rol'];
      ?>
      <a  href="inicio.php"><i class="bi bi-house"></i> Inicio</a>
      <a href="clientes.php"><i class="bi bi-people"></i> </i> Clientes</a>

      <a href="productos.php"><i class="bi bi-stars"></i> Productos</a>
      <a href="venta.php"><i class="bi bi-shop"></i> Ventas</a>
      <a href="molienda.php"><img src="img/molino.png" alt style="width: 30px; height: 30px;" > Molienda</a>
      <?php    
      if ($rol== "1") {
            ?>
            <a href="nuevo_Balance.php"><i class="bi bi-ui-checks"></i> Balances</a>
          <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-gear"></i> Administrar</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Usuarios</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
              </ul>
                
            <?php      
      }      
                
     ?>
                
    <a href="salir.php"><i class="bi bi-power"></i> Cerrar sesion</a>

