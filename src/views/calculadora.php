<h2>Calculadora</h2>

<form method="POST" action="index.php?page=pdf">

    <input type="hidden" name="tipo" value="calculadora">

    <label>Número 1:</label>
    <input type="number" name="num1" required>

    <br><br>

    <label>Número 2:</label>
    <input type="number" name="num2" required>

    <br><br>

    <button type="submit">Generar PDF</button>
</form>