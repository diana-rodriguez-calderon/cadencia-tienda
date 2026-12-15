<?php
require_once __DIR__ . '/colores.php';
require_once __DIR__ . '/navidad.php';

function resumenCarrito(PDO $pdo, array $carrito): array
{
    $productos = [];
    $totalCentimos = 0;
    $descuentoCentimos = 0;
    $campanaActiva = campanaNavidadActiva();
    if ($carrito) {
        $ids = array_map('intval', array_keys($carrito));
        $marcadores = implode(',', array_fill(0, count($ids), '?'));
        $consulta = $pdo->prepare("SELECT id, nombre, precio, imagen, categoria FROM productos WHERE id IN ($marcadores)");
        $consulta->execute($ids);
        $porId = array_column($consulta->fetchAll(PDO::FETCH_ASSOC), null, 'id');
        foreach ($carrito as $linea => $cantidad) {
            [$id, $color] = array_pad(explode(':', (string) $linea, 2), 2, '0');
            if (!isset($porId[$id])) {
                continue;
            }
            $producto = $porId[$id];
            $producto['linea'] = $linea;
            $producto['color'] = coloresDeProducto($producto['imagen'] ?? '')[(int) $color] ?? '';
            $producto['cantidad'] = (int) $cantidad;
            $subtotalCentimos = (int) round((float) $producto['precio'] * 100) * $producto['cantidad'];
            $producto['subtotal'] = $subtotalCentimos / 100;
            $totalCentimos += $subtotalCentimos;
            if ($campanaActiva && categoriaNavidad($producto['categoria'])) {
                $descuentoCentimos += intdiv($subtotalCentimos * DESCUENTO_NAVIDAD + 50, 100);
            }
            $productos[] = $producto;
        }
    }
    return [$productos, ($totalCentimos - $descuentoCentimos) / 100, $descuentoCentimos / 100];
}
