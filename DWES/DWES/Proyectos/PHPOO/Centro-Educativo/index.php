<?php
// Tarea 16: [Tarea] GitHub: Proyecto: Centro educativo

require_once __DIR__ . '/CentroEducativo.php';

$centro = new CentroEducativo('IES Doctor Fleming');

$centro->matricular(new Estudiante('00000001A', 'Ana', 'García López', 'F', 'Española', '2006-03-15', '2020-03-12', '2030-05-27', 'ABC000001', 'A001'));
$centro->matricular(new Estudiante('00000002B', 'Luis', 'Pérez Díaz', 'M', 'Española', '2005-11-02', '2020-03-12', '2030-05-27', 'ABC000001', 'A002'));
$centro->contratar(new Docente('00000003C', 'Marta', 'Suárez Vega', 'F', 'Española', '1980-07-20', '2020-03-12', '2030-05-27', 'ABC000001', 'D001', '2º DAW'));

function h(string $t): string { return htmlspecialchars($t); }
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title><?= h($centro->getNombre()) ?></title>
<style>body{font-family:sans-serif;margin:2rem}table{border-collapse:collapse;margin-bottom:2rem}th,td{border:1px solid #999;padding:.4rem .8rem}</style></head>
<body>
<h1><?= h($centro->getNombre()) ?></h1>

<h2>Estudiantes</h2>
<table><tr><th>Código</th><th>Nombre</th><th>DNI</th></tr>
<?php foreach ($centro->getEstudiantes() as $e): ?>
<tr><td><?= h($e->getCodigoAlumno()) ?></td><td><?= h($e->getNombreCompleto()) ?></td><td><?= h($e->getDni()) ?></td></tr>
<?php endforeach; ?>
</table>

<h2>Docentes</h2>
<table><tr><th>Código</th><th>Nombre</th><th>Aula</th></tr>
<?php foreach ($centro->getDocentes() as $d): ?>
<tr><td><?= h($d->getCodigoDocente()) ?></td><td><?= h($d->getNombreCompleto()) ?></td><td><?= h($d->getAula()) ?></td></tr>
<?php endforeach; ?>
</table>
</body>
</html>
