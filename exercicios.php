<!DOCTYPE html>
<html>
<head>
    <title>Verificar Divisibilidade</title>
</head>
<body>

<form method="post">
    Digite um número:
    <input type="number" name="numero" required>
    <button type="submit">Verificar</button>
</form>

<?php
function verificarDivisibilidade($numero) {
    if ($numero % 10 == 0) {
        return "O número é divisível por 10";
    } elseif ($numero % 5 == 0) {
        return "O número é divisível por 5";
    } elseif ($numero % 2 == 0) {
        return "O número é divisível por 2";
    } else {
        return "O número não é divisível por 10, 5 ou 2";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST["numero"];
    echo "<p>" . verificarDivisibilidade($numero) . "</p>";
}
?>

</body>
</html>