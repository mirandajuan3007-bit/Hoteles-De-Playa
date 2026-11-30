<?php
// CU-04: solo entran usuarios con sesion (huesped o administrador).
include_once("../includes/permisos.php");
permitirSolo(array("huesped", "admin"));

$titulo = "Mi carrito";
$raiz = "../";
$mensaje = "";
$noches = 0;
$total = 0;
$subtotalCalculado = false;
$fechaEntrada = "";
$fechaSalida = "";
$habitaciones = array();

require_once($raiz . "includes/conexion.php");

$elementosCarrito = array();
$excedeDisponibles = false;
if (isset($_COOKIE["carrito"]) && is_string($_COOKIE["carrito"])) {
    $carritoDecodificado = json_decode($_COOKIE["carrito"], true);
    if (is_array($carritoDecodificado)) {
        $elementosCarrito = $carritoDecodificado;
    }
}

foreach ($elementosCarrito as $elemento) {
    if (!is_array($elemento) || !isset($elemento["id"]) || !isset($elemento["cantidad"])) {
        continue;
    }

    $idHabitacion = (int)$elemento["id"];
    $cantidad = (int)$elemento["cantidad"];
    if ($idHabitacion <= 0 || $cantidad <= 0) {
        continue;
    }

    $consulta = mysqli_prepare(
        $conexion,
        "SELECT id, nombre, precio, disponibles FROM habitaciones WHERE id = ?"
    );
    mysqli_stmt_bind_param($consulta, "i", $idHabitacion);
    mysqli_stmt_execute($consulta);
    mysqli_stmt_bind_result($consulta, $idGuardado, $nombre, $precio, $disponibles);

    if (mysqli_stmt_fetch($consulta)) {
        // Avisa si en el carrito hay mas habitaciones de las disponibles.
        if ($cantidad > $disponibles) {
            $excedeDisponibles = true;
        }
        $habitaciones[] = array(
            "id" => $idGuardado,
            "nombre" => $nombre,
            "precio" => $precio,
            "disponibles" => $disponibles,
            "cantidad" => $cantidad,
            "subtotal" => 0
        );
    }

    mysqli_stmt_close($consulta);
}

// Si el administrador elimino una habitacion que estaba en el carrito, se quita
// de la cookie; si no, no se podria quitar desde aqui y el pago siempre fallaria.
if (isset($_COOKIE["carrito"]) && count($habitaciones) < count($elementosCarrito)) {
    $carritoLimpio = array();
    foreach ($habitaciones as $habitacion) {
        $carritoLimpio[] = array("id" => (int)$habitacion["id"], "cantidad" => (int)$habitacion["cantidad"]);
    }
    setcookie("carrito", json_encode($carritoLimpio), time() + 7 * 24 * 60 * 60, "/");
    $_COOKIE["carrito"] = json_encode($carritoLimpio);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fechaEntrada = trim($_POST["fecha_entrada"] ?? "");
    $fechaSalida = trim($_POST["fecha_salida"] ?? "");

    $entrada = DateTime::createFromFormat("!Y-m-d", $fechaEntrada);
    $salida = DateTime::createFromFormat("!Y-m-d", $fechaSalida);

    if (count($habitaciones) === 0) {
        $mensaje = "Tu carrito está vacío.";
    } elseif (
        $entrada === false || $salida === false ||
        $entrada->format("Y-m-d") !== $fechaEntrada ||
        $salida->format("Y-m-d") !== $fechaSalida ||
        $salida <= $entrada
    ) {
        $mensaje = "La fecha de salida debe ser posterior a la fecha de entrada.";
    } elseif ($fechaEntrada < date("Y-m-d")) {
        $mensaje = "La fecha de entrada no puede ser anterior a hoy.";
    } else {
        $noches = $entrada->diff($salida)->days;

        foreach ($habitaciones as $habitacion) {
            if ($habitacion["cantidad"] > $habitacion["disponibles"]) {
                $mensaje = "La cantidad seleccionada supera la disponibilidad de una habitación.";
                break;
            }
        }

        if ($mensaje === "") {
            foreach ($habitaciones as $indice => $habitacion) {
                $subtotal = round($habitacion["precio"] * $habitacion["cantidad"] * $noches, 2);
                $habitaciones[$indice]["subtotal"] = $subtotal;
                $total += $subtotal;
            }
            $subtotalCalculado = true;
        }
    }
}

mysqli_close($conexion);
include($raiz . "includes/encabezado.php");
?>

<link rel="stylesheet" href="carrito.css">

<h2>Mi carrito</h2>
<p class="subtitulo">Elige tus fechas para calcular el costo de tu estancia.</p>

<script src="../js/validaciones.js"></script>
<script src="carrito.js"></script>
<script>
function validarFechas() {
    var fechaEntrada = document.getElementById("fecha_entrada").value;
    var fechaSalida = document.getElementById("fecha_salida").value;

    if (campoVacio(fechaEntrada) || campoVacio(fechaSalida)) {
        alert("Selecciona las fechas de entrada y salida.");
        return false;
    }
    if (fechaEntrada < "<?php echo date("Y-m-d"); ?>") {
        alert("La fecha de entrada no puede ser anterior a hoy.");
        return false;
    }
    if (fechaSalida <= fechaEntrada) {
        alert("La fecha de salida debe ser posterior a la fecha de entrada.");
        return false;
    }
    return true;
}

// Antes de ir al pago: manda las fechas que se ven en pantalla y revisa que
// las cantidades escritas ya se hayan guardado con "Actualizar".
function prepararPago() {
    if (!validarFechas()) {
        return false;
    }
    var lista = leerCarrito();
    for (var i = 0; i < lista.length; i++) {
        var campo = document.getElementById("cant-" + lista[i].id);
        if (campo != null && Number(campo.value) != Number(lista[i].cantidad)) {
            alert("Pulsa \"Actualizar\" para guardar la nueva cantidad antes de pagar.");
            return false;
        }
    }
    document.getElementById("pago_entrada").value = document.getElementById("fecha_entrada").value;
    document.getElementById("pago_salida").value = document.getElementById("fecha_salida").value;
    return true;
}

// No deja pedir mas habitaciones de las que hay disponibles.
function actualizarCantidad(id, disponibles) {
   var nueva = document.getElementById("cant-" + id).value;

   if (!numeroValido(nueva, 1, 10)) {
      alert("La cantidad debe ser un número entero entre 1 y 10.");
      return;
    }
    if (Number(nueva) > disponibles) {
        alert("Solo hay " + disponibles + " habitaciones disponibles de este tipo.");
        return;
    }
    if (!confirmarAccion("¿Cambiar la cantidad de esta habitación?")) {
        return;
    }
    cambiarCantidad(id, nueva);
    actualizarContadorCarrito();
    recalcularTotales();
}

function pedirQuitar(id) {
    if (!confirmarAccion("¿Quitar esta habitación del carrito?")) {
        return;
    }
    quitarDelCarrito(id);
    actualizarContadorCarrito();
    var fila = document.getElementById("fila-" + id);
    fila.parentNode.removeChild(fila);
    if (contarFilas() == 0) {
        window.location.href = "index.php";
        return;
    }
    recalcularTotales();
}
</script>

<?php if ($mensaje !== "") { ?>
    <div class="mensaje-error" role="alert"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8"); ?></div>
<?php } elseif ($excedeDisponibles) { ?>
    <div class="mensaje-error" role="alert">Una o más habitaciones superan la cantidad disponible. Ajusta la cantidad.</div>
<?php } ?>

<?php if (count($habitaciones) === 0) { ?>
    <div class="carrito-vacio">
        <p>Tu carrito está vacío.</p>
        <p><a href="../index.php" class="boton">Volver al inicio</a></p>
    </div>
<?php } else { ?>
    <form class="formulario formulario-fechas" method="post" action="index.php" onsubmit="return validarFechas();">
        <div class="campo">
        <label for="fecha_entrada">Fecha de entrada</label>
        <input type="date" id="fecha_entrada" name="fecha_entrada" required onchange="recalcularTotales()"
               value="<?php echo htmlspecialchars($fechaEntrada, ENT_QUOTES, "UTF-8"); ?>">
        </div>

        <div class="campo">
        <label for="fecha_salida">Fecha de salida</label>
        <input type="date" id="fecha_salida" name="fecha_salida" required onchange="recalcularTotales()"
               value="<?php echo htmlspecialchars($fechaSalida, ENT_QUOTES, "UTF-8"); ?>">
        </div>

        <div class="botones">
            <button type="submit" class="boton">Calcular subtotales</button>
            <a href="../index.php" class="boton boton-cancelar">Cancelar</a>
        </div>
    </form>

    <?php if ($subtotalCalculado) { ?>
        <h3>Resumen de estancia</h3>
        <p class="carrito-estancia">
            Entrada: <?php echo htmlspecialchars($fechaEntrada, ENT_QUOTES, "UTF-8"); ?>;
            salida: <?php echo htmlspecialchars($fechaSalida, ENT_QUOTES, "UTF-8"); ?>;
            noches: <?php echo $noches; ?>.
        </p>
    <?php } ?>

    <table class="tabla">
        <thead>
            <tr>
                <th>Habitación</th>
                <th>Precio por noche</th>
                <th>Cantidad</th>
                <?php if ($subtotalCalculado) { ?><th>Noches</th><?php } ?>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($habitaciones as $habitacion) { ?>
                <tr id="fila-<?php echo (int)$habitacion["id"]; ?>" data-id="<?php echo (int)$habitacion["id"]; ?>" data-precio="<?php echo (float)$habitacion["precio"]; ?>">
                    <td><?php echo htmlspecialchars($habitacion["nombre"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td>$<?php echo number_format($habitacion["precio"], 2); ?></td>
                    <td>
                        <input type="number" class="campo-cantidad" id="cant-<?php echo (int)$habitacion["id"]; ?>" min="1" max="10" oninput="recalcularTotales()"
                               value="<?php echo (int)$habitacion["cantidad"]; ?>" aria-label="Cantidad">
                        <button type="button" class="boton boton-chico" onclick="actualizarCantidad(<?php echo (int)$habitacion["id"]; ?>, <?php echo (int)$habitacion["disponibles"]; ?>)">Actualizar</button>
                        <?php if ($habitacion["cantidad"] > $habitacion["disponibles"]) { ?>
                            <br><span class="texto-error">Solo hay <?php echo (int)$habitacion["disponibles"]; ?> disponibles.</span>
                        <?php } ?>
                    </td>
                    <?php if ($subtotalCalculado) { ?><td id="noches-<?php echo (int)$habitacion["id"]; ?>"><?php echo $noches; ?></td><?php } ?>
                    <td id="sub-<?php echo (int)$habitacion["id"]; ?>">
                        <?php if ($subtotalCalculado) { ?>
                            $<?php echo number_format($habitacion["subtotal"], 2); ?>
                        <?php } else { ?>
                            Se calcula al elegir las fechas
                        <?php } ?>
                    </td>
                    <td>
                        <button type="button" class="boton boton-chico boton-cancelar" onclick="pedirQuitar(<?php echo (int)$habitacion["id"]; ?>)">Quitar</button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="carrito-total">
    <h3>Total: $<span id="total"><?php echo number_format($total, 2); ?></span></h3>
    <?php if ($subtotalCalculado) { ?>
        <form method="post" action="../pago/index.php" onsubmit="return prepararPago();">
            <input type="hidden" id="pago_entrada" name="fecha_entrada" value="<?php echo htmlspecialchars($fechaEntrada, ENT_QUOTES, "UTF-8"); ?>">
            <input type="hidden" id="pago_salida" name="fecha_salida" value="<?php echo htmlspecialchars($fechaSalida, ENT_QUOTES, "UTF-8"); ?>">
            <button type="submit" class="boton">Pagar</button>
        </form>
    <?php } ?>
    </div>
<?php } ?>

<?php include($raiz . "includes/pie.php"); ?>
