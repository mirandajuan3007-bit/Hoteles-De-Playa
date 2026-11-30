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
            <a href="<?php echo $raiz; ?>autenticacion/login.php">Iniciar sesión</a>
            <a href="<?php echo $raiz; ?>carrito/index.php">Mi carrito</a>
        </div>
    </div>
    <p class="pie-final">Hoteles de Playa · Proyecto DAW</p>
</footer>

</body>
</html>
