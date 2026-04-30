<!DOCTYPE html>
<html>
<head>
    <title>Cálculo de IMC</title>
</head>
<body>

<form method="post">
    Peso (kg): 
    <input type="number" step="0.1" name="peso" required><br><br>

    Altura (m): 
    <input type="number" step="0.01" name="altura" required><br><br>

    <button type="submit">Calcular IMC</button>
</form>

<?php
function calcularIMC($peso, $altura) {
    return $peso / ($altura * $altura);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];

    $imc = calcularIMC($peso, $altura);

    echo "<p>Seu IMC é: " . number_format($imc, 2) . "</p>";
}
?>

</body>
</html>