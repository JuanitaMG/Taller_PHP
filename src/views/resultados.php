<h2 class="text-center mb-4">Calculadora</h2>

<form method="POST" action="index.php?page=calculadora" class="text-center">

    <label>Número 1:</label>
    <input type="number" name="num1" required class="form-control w-50 mx-auto">

    <br>

    <label>Número 2:</label>
    <input type="number" name="num2" required class="form-control w-50 mx-auto">

    <br>

    <button type="submit" class="btn btn-rosado">Calcular</button>
</form>


<?php if (isset($suma)) : ?>

<hr>

<h3 class="text-center">Resultados</h3>

<ul class="list-group w-50 mx-auto">
    <li class="list-group-item">Suma: <?= $suma ?></li>
    <li class="list-group-item">Resta: <?= $resta ?></li>
    <li class="list-group-item">Multiplicación: <?= $multiplicacion ?></li>
    <li class="list-group-item">División: <?= $division ?></li>
</ul>

<br>

<!-- BOTÓN PDF -->
<form method="POST" action="index.php?page=pdf" class="text-center">
    <input type="hidden" name="tipo" value="calculadora">
    <input type="hidden" name="num1" value="<?= $_POST['num1'] ?>">
    <input type="hidden" name="num2" value="<?= $_POST['num2'] ?>">

    <button type="submit" class="btn btn-rosado">
        Descargar PDF
    </button>
</form>

<br>

<div class="text-center">
    <a href="index.php?page=home" class="btn btn-rosado">Volver al inicio</a>
</div>

<?php endif; ?>