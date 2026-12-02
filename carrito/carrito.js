// Lee la cookie "carrito" y devuelve la lista de habitaciones.
function leerCarrito() {
    var partes = document.cookie.split("; ");
    for (var i = 0; i < partes.length; i++) {
        if (partes[i].indexOf("carrito=") == 0) {
            try {
                var datos = JSON.parse(decodeURIComponent(partes[i].substring(8)));
                if (datos instanceof Array) {
                    return datos;
                }
            } catch (error) {
                // Cookie dañada: se trata como carrito vacío.
            }
            return [];
        }
    }
    return [];
}

// Guarda la lista en la cookie "carrito" por 7 días, disponible en todo el sitio.
function guardarCarrito(lista) {
    var caduca = new Date();
    caduca.setDate(caduca.getDate() + 7);
    var valor = encodeURIComponent(JSON.stringify(lista));
    document.cookie = "carrito=" + valor + "; expires=" + caduca.toUTCString() + "; path=/";
}

// Si el tipo ya está en el carrito, suma la cantidad. Máximo 10 por tipo.
function agregarAlCarrito(id, cantidad) {
    if (!numeroValido(cantidad, 1, 10)) {
        alert("La cantidad debe ser un número entero entre 1 y 10.");
        return false;
    }

    var lista = leerCarrito();
    var encontrado = false;
    for (var i = 0; i < lista.length; i++) {
        if (lista[i].id == id) {
            var nueva = lista[i].cantidad + Number(cantidad);
            if (!numeroValido(nueva, 1, 10)) {
                alert("Solo puedes reservar hasta 10 habitaciones del mismo tipo.");
                return false;
            }
            lista[i].cantidad = nueva;
            encontrado = true;
        }
    }
    if (!encontrado) {
        lista.push({ id: id, cantidad: Number(cantidad) });
    }

    guardarCarrito(lista);
    return true;
}

// Cambia la cantidad de un tipo de habitación (CU-12). Debe estar entre 1 y 10.
function cambiarCantidad(id, nueva) {
    if (!numeroValido(nueva, 1, 10)) {
        alert("La cantidad debe ser un número entero entre 1 y 10.");
        return false;
    }

    var lista = leerCarrito();
    for (var i = 0; i < lista.length; i++) {
        if (lista[i].id == id) {
            lista[i].cantidad = Number(nueva);
        }
    }

    guardarCarrito(lista);
    return true;
}

// Quita un tipo de habitación del carrito (CU-13).
function quitarDelCarrito(id) {
    var lista = leerCarrito();
    var nueva = [];
    for (var i = 0; i < lista.length; i++) {
        if (lista[i].id != id) {
            nueva.push(lista[i]);
        }
    }

    guardarCarrito(nueva);
    return true;
}

// Cuenta las noches entre las fechas del formulario. Devuelve 0 si no son válidas.
function calcularNoches() {
    if (document.getElementById("fecha_entrada") == null) {
        return 0;
    }
    var entrada = document.getElementById("fecha_entrada").value;
    var salida = document.getElementById("fecha_salida").value;
    if (entrada == "" || salida == "") {
        return 0;
    }
    var dias = (new Date(salida) - new Date(entrada)) / 86400000;
    if (dias > 0) {
        return dias;
    }
    return 0;
}

// Cuenta las filas de habitaciones que hay en la tabla.
function contarFilas() {
    var total = 0;
    var filas = document.getElementsByTagName("tr");
    for (var i = 0; i < filas.length; i++) {
        if (filas[i].getAttribute("data-precio") != null) {
            total = total + 1;
        }
    }
    return total;
}

// Recalcula subtotales y total (CU-14) con la cantidad escrita en cada fila.
function recalcularTotales() {
    if (document.getElementById("fecha_entrada") == null) {
        return;
    }
    var noches = calcularNoches();
    var total = 0;
    var filas = document.getElementsByTagName("tr");
    for (var i = 0; i < filas.length; i++) {
        var id = filas[i].getAttribute("data-id");
        if (id == null) {
            continue;
        }
        var precio = Number(filas[i].getAttribute("data-precio"));
        var texto = document.getElementById("cant-" + id).value;
        var cantidad = 0;
        if (numeroValido(texto, 1, 10)) {
            cantidad = Number(texto);
        }
        var subtotal = precio * cantidad * noches;
        total = total + subtotal;
        var celda = document.getElementById("sub-" + id);
        if (noches > 0) {
            celda.innerHTML = "$" + formatoPesos(subtotal);
        } else {
            celda.innerHTML = "Se calcula al elegir las fechas";
        }
        // Si ya se mostro la columna de noches, tambien se actualiza.
        var celdaNoches = document.getElementById("noches-" + id);
        if (celdaNoches != null) {
            celdaNoches.innerHTML = noches;
        }
    }
    document.getElementById("total").innerHTML = formatoPesos(total);
    actualizarResumen(noches);
}

// Muestra el resumen y el botón Pagar solo cuando las fechas son válidas.
function actualizarResumen(noches) {
    var resumen = document.getElementById("resumen");
    var formPago = document.getElementById("form-pago");
    if (noches > 0) {
        resumen.innerHTML = "Entrada: " + document.getElementById("fecha_entrada").value + "; salida: " + document.getElementById("fecha_salida").value + "; noches: " + noches + ".";
        formPago.style.display = "block";
    } else {
        resumen.innerHTML = "Elige una fecha de entrada y una de salida posteriores.";
        formPago.style.display = "none";
    }
}

// Al cargar la página, calcula todo con las fechas que ya estén escritas.
document.addEventListener("DOMContentLoaded", function () {
    recalcularTotales();
});

// Da formato con coma de miles y dos decimales, igual que number_format() de PHP: 10,000.00
function formatoPesos(numero) {
    return numero.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
