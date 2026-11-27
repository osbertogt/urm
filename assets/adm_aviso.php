<?php
/**
 * Aviso de pago enviado desde ADM. El agente lo guarda en _adm_aviso.php (raíz del sitio).
 * Sin aviso, o si el archivo no se puede leer, devuelve '' y la pantalla queda igual.
 */
if (!function_exists('adm_aviso_html')) {
    function adm_aviso_html($clases = '')
    {
        $archivo = dirname(__DIR__) . '/_adm_aviso.php';
        if (!is_file($archivo)) {
            return '';
        }
        // Se lee como texto (no se incluye): primera línea de guarda + JSON
        $partes = explode("\n", (string)@file_get_contents($archivo), 2);
        $aviso = json_decode(isset($partes[1]) ? $partes[1] : '', true);
        $texto = (is_array($aviso) && isset($aviso['texto'])) ? trim((string)$aviso['texto']) : '';
        if ($texto === '') {
            return '';
        }
        return '<div class="alert alert-warning ' . htmlspecialchars($clases, ENT_QUOTES, 'UTF-8')
            . '" role="alert" style="overflow-wrap:anywhere"><i class="bi bi-exclamation-triangle-fill me-1"></i>'
            . nl2br(htmlspecialchars($texto, ENT_QUOTES, 'UTF-8')) . '</div>';
    }
}
