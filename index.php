<?php
$titulo = "Inicio";
$raiz = "";
include($raiz . "includes/encabezado.php");
?>

<!-- Portada: foto grande con el texto delante -->
<section class="portada">
    <div class="portada-texto">
        <?php if ($rol == "") { ?>
            <!-- Visitante -->
            <span class="etiqueta">Todo incluido</span>
            <h2>Tu descanso frente al mar</h2>
            <p>Habitaciones cómodas, playa de arena blanca y atardeceres inolvidables.</p>
            <a href="<?php echo $raiz; ?>catalogo/index.php" class="boton">Ver habitaciones</a>
            <a href="<?php echo $raiz; ?>autenticacion/registro.php" class="boton boton-claro">Crear cuenta</a>
        <?php } else { ?>
            <!-- Usuario con sesion: saludo con su nombre y accesos segun su rol -->
            <span class="etiqueta">Bienvenido de nuevo</span>
            <h2>Hola, <?php echo htmlspecialchars($_SESSION["usuario_nombre"], ENT_QUOTES, "UTF-8"); ?></h2>
            <p>¿Listo para tu próxima escapada al mar? Elige tu habitación y reserva en pocos pasos.</p>
            <a href="<?php echo $raiz; ?>catalogo/index.php" class="boton">Ver habitaciones</a>
            <a href="<?php echo $raiz; ?>carrito/index.php" class="boton boton-claro">Mi carrito</a>
            <?php if ($rol == "admin") { ?>
                <a href="<?php echo $raiz; ?>admin/index.php" class="boton boton-claro">Administración</a>
            <?php } ?>
        <?php } ?>
    </div>
</section>

<!-- Barra de busqueda rapida: manda los mismos datos que busqueda/index.php (CU-10) -->
<form class="barra-reserva" method="get" action="<?php echo $raiz; ?>busqueda/index.php" onsubmit="return validarBusquedaInicio();" novalidate>
    <input type="hidden" name="buscar" value="1">
    <div class="campo">
        <label for="inicio-texto">¿Qué buscas?</label>
        <input type="text" id="inicio-texto" name="texto" maxlength="100" placeholder="Vista al mar, balcón, suite...">
    </div>
    <div class="campo">
        <label for="inicio-categoria">Categoría</label>
        <select id="inicio-categoria" name="categoria">
            <option value="">Todas</option>
            <?php foreach ($categoriasMenu as $categoriaMenu) { ?>
                <option value="<?php echo htmlspecialchars($categoriaMenu, ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($categoriaMenu, ENT_QUOTES, "UTF-8"); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="campo">
        <label for="inicio-precio">Precio máximo</label>
        <input type="number" id="inicio-precio" name="precio_max" min="0" max="1000000" step="100" placeholder="Sin límite">
    </div>
    <button type="submit" class="boton">Buscar</button>
</form>

<!-- Validacion de la barra de busqueda (mismas reglas que busqueda/busqueda.js) -->
<script src="<?php echo $raiz; ?>js/validaciones.js"></script>
<script>
function validarBusquedaInicio() {
    var texto = document.getElementById("inicio-texto").value.trim();
    var maximo = document.getElementById("inicio-precio").value.trim();

    if (texto.length > 100) {
        alert("El texto de búsqueda no puede pasar de 100 caracteres.");
        return false;
    }

    // El precio admite centavos; numeroValido() solo acepta enteros.
    if (!campoVacio(maximo)) {
        if (!/^\d+(\.\d{1,2})?$/.test(maximo) || Number(maximo) > 1000000) {
            alert("El precio máximo debe ser un número de hasta dos decimales entre 0 y 1000000.");
            return false;
        }
    }

    return true;
}
</script>

<!-- Bienvenida: texto y foto en dos columnas -->
<section class="bienvenida">
    <div class="bienvenida-texto">
        <span class="etiqueta">Nuestro hotel</span>
        <h2>Bienvenido a Hoteles de Playa</h2>
        <p>Disfruta de unas vacaciones a la orilla del mar. Contamos con habitaciones para parejas,
           familias y grupos, todas a unos pasos de la playa.</p>
        <p>Consulta nuestras habitaciones, elige tus fechas y reserva tu estancia en pocos pasos.</p>
    </div>
    <img src="<?php echo $raiz; ?>imagenes/inicio/hotel-playa.jpg" alt="Alberca del hotel con vista al mar">
</section>

<!-- Servicios del hotel -->
<div class="seccion-titulo">
    <span class="etiqueta">Servicios</span>
    <h2>Todo lo que necesitas para descansar</h2>
</div>
<section class="servicios">
    <div class="servicio">
        <div class="servicio-icono" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 12a9 9 0 0 1 18 0z"/><path d="M12 12v9"/><path d="M8 21h8"/></svg></div>
        <h3>Playa privada</h3>
        <p>Camastros y sombrillas en la arena para todos nuestros huéspedes.</p>
    </div>
    <div class="servicio">
        <div class="servicio-icono" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M2 18c2 0 2-1.5 4-1.5s2 1.5 4 1.5 2-1.5 4-1.5 2 1.5 4 1.5 2-1.5 4-1.5"/><path d="M8 14V5a2 2 0 0 1 4 0"/><path d="M16 14V5a2 2 0 0 0-4 0"/><path d="M8 9h8"/></svg></div>
        <h3>Alberca</h3>
        <p>Albercas para adultos y niños con vista al mar.</p>
    </div>
    <div class="servicio">
        <div class="servicio-icono" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M7 3v8a2 2 0 0 0 2 2v8"/><path d="M11 3v8a2 2 0 0 1-2 2"/><path d="M17 21V3c-2 1-3 4-3 8h3"/></svg></div>
        <h3>Restaurante</h3>
        <p>Comida regional e internacional durante todo el día.</p>
    </div>
</section>

<!-- Invitacion final con la foto del atardecer de fondo -->
<section class="invitacion">
    <h2>Reserva tu estancia</h2>
    <p>Elige tu habitación y vive el mar como nunca.</p>
    <a href="<?php echo $raiz; ?>catalogo/index.php" class="boton">Ver habitaciones</a>
</section>

<?php include($raiz . "includes/pie.php"); ?>
