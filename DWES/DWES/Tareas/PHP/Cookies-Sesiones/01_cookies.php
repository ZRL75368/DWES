<?php
// 1. Cookies

$visitas = (int) ($_COOKIE['visitas'] ?? 0) + 1;
setcookie('visitas', (string) $visitas, ['expires' => time() + 86400 * 30, 'httponly' => true, 'samesite' => 'Lax']);
echo "Número de visitas: $visitas";
