<?php
/**
 * Sistema de estado de cuenta de tarjeta de crédito.
 */

const TASA_INTERES = 0.026;  // 2.6%
const TASA_CASHBACK = 0.001; // 0.1%

// Arreglo de transacciones: cada una con id, descripcion y monto.
$transacciones = [];

/**
 * Registra una nueva transacción en el arreglo $transacciones.
 */
function registrarTransaccion($id, $descripcion, $monto)
{
    global $transacciones;

    array_push($transacciones, [
        'id' => $id,
        'descripcion' => $descripcion,
        'monto' => $monto,
    ]);
}

/**
 * Recorre $transacciones, calcula los totales y muestra/retorna
 * el estado de cuenta detallado.
 */
function generarEstadoDeCuenta()
{
    global $transacciones;

    $montoContado = 0;
    $detalle = "";

    foreach ($transacciones as $transaccion) {
        $montoContado += $transaccion['monto'];
        $descripcion = $transaccion['descripcion'];
        $longitud = preg_match_all('/./us', $descripcion);
        $relleno = str_repeat(' ', max(0, 30 - $longitud));
        $detalle .= sprintf(
            "  #%d - %s%s $%10.2f\n",
            $transaccion['id'],
            $descripcion,
            $relleno,
            $transaccion['monto']
        );
    }

    $montoConInteres = $montoContado * (1 + TASA_INTERES);
    $cashback = $montoContado * TASA_CASHBACK;
    $montoFinal = $montoConInteres - $cashback;

    $reporte = "===== ESTADO DE CUENTA =====\n\n";
    $reporte .= "Detalle de transacciones:\n";
    $reporte .= $detalle;
    $reporte .= "\n";
    $reporte .= sprintf("Monto total de contado:         $%10.2f\n", $montoContado);
    $reporte .= sprintf("Monto total con interés (2.6%%): $%10.2f\n", $montoConInteres);
    $reporte .= sprintf("Cash back (0.1%% del contado):   $%10.2f\n", $cashback);
    $reporte .= sprintf("Monto final a pagar:            $%10.2f\n", $montoFinal);
    $reporte .= "\n=============================\n";

    // Mostrar en pantalla
    echo $reporte;

    // Generar archivo de texto con referencia permanente
    file_put_contents(__DIR__ . '/estado_cuenta.txt', $reporte);
}

// --- Simulación de transacciones ---
registrarTransaccion(1, "Supermercado La Colonia", 45.50);
registrarTransaccion(2, "Gasolinera Puma", 30.00);
registrarTransaccion(3, "Restaurante El Patio", 22.75);
registrarTransaccion(4, "Compra en línea Amazon", 89.99);
registrarTransaccion(5, "Farmacia Fischel", 15.30);

// Generar y mostrar el estado de cuenta
generarEstadoDeCuenta();
