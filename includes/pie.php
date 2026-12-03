<?php
// CU-04: si alguien abre este archivo directo en el navegador, lo manda al inicio.
if (!isset($raiz)) {
    header("Location: ../index.php");
    exit;
}
?>
</main>

<footer class="pie">
    <div class="pie-columnas">
        <div>
            <h4>Hoteles de Playa</h4>
            <p>Tu descanso frente al mar.</p>
        </div>
        <div>
            <p class="pie-titulo">Explora</p>
            <a href="<?php echo $raiz; ?>catalogo/index.php">Habitaciones</a>
            <a href="<?php echo $raiz; ?>busqueda/index.php">Buscar</a>
        </div>
        <div>
            <p class="pie-titulo">Tu cuenta</p>
            <?php if ($rol == "") { ?>
                <!-- Visitante: solo puede entrar o crear su cuenta -->
                <a href="<?php echo $raiz; ?>autenticacion/login.php">Iniciar sesión</a>
                <a href="<?php echo $raiz; ?>autenticacion/registro.php">Registrarse</a>
            <?php } else { ?>
                <!-- Con sesion: mismas opciones que el menu ($rol viene de encabezado.php) -->
                <a href="<?php echo $raiz; ?>carrito/index.php">Mi carrito</a>
                <?php if ($rol == "admin") { ?>
                    <a href="<?php echo $raiz; ?>admin/index.php">Administración</a>
                <?php } ?>
                <a href="<?php echo $raiz; ?>autenticacion/cerrar_sesion.php" onclick="return confirm('¿Deseas cerrar la sesión?');">Cerrar sesión</a>
            <?php } ?>
        </div>
    </div>
    <p class="pie-final">Hoteles de Playa · Proyecto DAW</p>
</footer>

</body>
</html>
