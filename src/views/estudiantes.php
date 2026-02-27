<!DOCTYPE html>
<html>
<head>
    <title>Resultados Académicos</title>
</head>
<body>

<h1>Resultados Académicos</h1>

<h2>Resultados Académicos</h2>

<h3>Promedios por Carrera</h3>
<ul>
<?php foreach($promedios as $carrera => $prom): ?>
    <li><b><?= $carrera ?>:</b> <?= number_format($prom,2) ?></li>
<?php endforeach; ?>
</ul>

<h3>Carrera más difícil</h3>
<p><?= $carreraDificil ?></p>

<h3>Estudiantes superiores al promedio</h3>
<ul>
<?php foreach($superiores as $nombre): ?>
    <li><?= $nombre ?></li>
<?php endforeach; ?>
</ul>

<form method="POST" action="index.php?page=pdf">
    <input type="hidden" name="tipo" value="estudiantes">
    <button class="btn btn-pastel mt-3">Descargar PDF</button>
</form>

<a href="index.php?page=home" class="btn btn-pastel mt-3">Volver al inicio</a>

</body>
</html>