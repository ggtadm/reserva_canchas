<?php
// utils/helpers.php

function formatear_colones($monto) {
    return '₡' . number_format($monto, 2, ',', '.');
}

function fecha_legible($fecha) {
    return date("d/m/Y", strtotime($fecha));
}

function hora_legible($hora) {
    return date("H:i", strtotime($hora));
}

function valor_o_nd($valor) {
    return empty($valor) ? 'N/D' : $valor;
}
