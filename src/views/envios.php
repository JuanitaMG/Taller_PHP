<!DOCTYPE html>
<html>
<head>
    <title>Resultados Envíos</title>
</head>
<body>

<h2>Resultados Envíos</h2>

<p><b>Costo total entregados:</b> <?= $total ?></p>
<p><b>Ciudad con mayor peso:</b> <?= $ciudad ?></p>
<p><b>Transportista más exitoso:</b> <?= $transportista ?></p>

<form method="POST" action="index.php?page=pdf">
    <input type="hidden" name="tipo" value="envios">
    <button class="btn btn-pastel mt-3">Descargar PDF</button>
</form>

<a href="index.php?page=home" class="btn btn-pastel mt-3">Volver al inicio</a>

</body>
</html>