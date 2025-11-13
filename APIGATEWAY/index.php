<?php
header('Content-Type: application/json; charset=utf-8');

// URL del servicio externo
$apiUrl = "https://dummyjson.com/products";

// Inicializa cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// Si hay error
if ($error) {
    echo json_encode([
        "estado" => false,
        "mensaje" => "Error al conectar con la API externa",
        "error" => $error
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Decodifica el JSON recibido
$data = json_decode($response, true);

if (!isset($data['products'])) {
    echo json_encode([
        "estado" => false,
        "mensaje" => "Respuesta inválida de la API"
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Filtrar solo los campos que necesitas
$filtrados = array_map(function ($producto) {
    return [
        'Id' => $producto['id'],
        'Título' => $producto['title'],
        'Descripción' => $producto['description'],
        'Categoría' => $producto['category'],
        'Precio' => $producto['price'],
        'Existencias' => $producto['stock'],
        'Código de barras' => $producto['meta']['barcode'] ?? ('BAR-' . str_pad($producto['id'], 5, '0', STR_PAD_LEFT)),
        'Código QR' => $producto['meta']['qrCode'] ?? ('QR-' . str_pad($producto['id'], 5, '0', STR_PAD_LEFT)),
        'Imágenes' => $producto['images']
    ];
}, $data['products']);

echo json_encode([
    "estado" => $httpCode === 200,
    "cantidadProductos" => count($filtrados),
    "productos" => $filtrados
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
