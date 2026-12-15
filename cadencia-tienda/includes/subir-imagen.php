<?php
require_once __DIR__ . '/idioma.php';
require_once __DIR__ . '/vistas.php';

const LIMITE_IMAGEN = 2 * 1024 * 1024;

function guardarImagenSubida(?array $archivo, string $imagenAnterior): ?string
{
    $estado = $archivo['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($estado === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($estado, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || ($archivo['size'] ?? 0) > LIMITE_IMAGEN) {
        throw new RuntimeException(tr('La foto no puede superar los 2 MB.', 'The photo must be 2 MB or smaller.'));
    }
    if ($estado !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
        throw new RuntimeException(tr('No se pudo recibir la foto. Vuelve a seleccionarla.', 'The photo could not be uploaded. Select it again.'));
    }

    $tipos = [
        IMAGETYPE_JPEG => ['image/jpeg', 'jpg'],
        IMAGETYPE_PNG => ['image/png', 'png'],
    ];
    $informacion = @getimagesize($archivo['tmp_name']);
    $tipo = $tipos[$informacion[2] ?? 0] ?? null;
    if (!$tipo || (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']) !== $tipo[0]) {
        throw new RuntimeException(tr('Selecciona una imagen JPG o PNG válida.', 'Select a valid JPG or PNG image.'));
    }

    $base = baseImagenProducto($imagenAnterior);
    $identificador = bin2hex(random_bytes(16));
    $nombre = $base ? $base . '-subida-' . $identificador : 'foto-' . $identificador;
    $ruta = 'img/' . $nombre . '.' . $tipo[1];
    if (!move_uploaded_file($archivo['tmp_name'], __DIR__ . '/../' . $ruta)) {
        throw new RuntimeException(tr('No se pudo guardar la foto en la carpeta img.', 'The photo could not be saved in the img folder.'));
    }
    return $ruta;
}
