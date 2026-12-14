<?php
// Tarea 17: [Tarea] GitHub: Proyecto: Calculadora

require_once __DIR__ . '/Calculadora.php';

$resultado = null;
$error = null;
$a = $_POST['a'] ?? '';
$b = $_POST['b'] ?? '';
$op = $_POST['operacion'] ?? 'suma';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {

    if (!is_numeric($a) || ($op !== 'raiz' && !is_numeric($b))) {
        $error = 'Introduce números válidos';
    } else {
        try {
            $resultado = (new Calculadora())->calcular((float) $a, (float) $b, (string) $op);
        } catch (InvalidArgumentException $ex) {
            $error = $ex->getMessage();
        }
    }
}
function h($t): string { return htmlspecialchars(is_scalar($t) ? (string) $t : ''); }
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Calculadora</title>
<style>body{font-family:sans-serif;max-width:22rem;margin:2rem auto}input,select,button{display:block;width:100%;margin:.5rem 0;padding:.5rem;box-sizing:border-box}</style></head>
<body>
<h1>Calculadora</h1>
<form method="post">
    <input type="number" step="any" name="a" value="<?= h($a) ?>" placeholder="Primer número" required>
    <input type="number" step="any" name="b" value="<?= h($b) ?>" placeholder="Segundo número">
    <select name="operacion">
    <?php foreach (Calculadora::OPERACIONES as $valor => $texto): ?>
        <option value="<?= $valor ?>" <?= $op === $valor ? 'selected' : '' ?>><?= $texto ?></option>
    <?php endforeach; ?>
    </select>
    <button type="submit">Calcular</button>
</form>
<?php if ($error !== null): ?><p style="color:#b00"><?= h($error) ?></p><?php endif; ?>
<?php if ($resultado !== null): ?><p><strong>Resultado: <?= h($resultado) ?></strong></p><?php endif; ?>
</body>
</html>
