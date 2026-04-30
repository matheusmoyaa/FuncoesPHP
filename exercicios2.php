<!DOCTYPE html>
<html>
<head>
    <title>Classificar Triângulo</title>
</head>
<body>

<form method="post">
    Lado 1: <input type="number" name="lado1" required><br><br>
    Lado 2: <input type="number" name="lado2" required><br><br>
    Lado 3: <input type="number" name="lado3" required><br><br>
    <button type="submit">Verificar</button>
</form>

<?php
function classificarTriangulo($a, $b, $c) {
   
    if ($a + $b > $c && $a + $c > $b && $b + $c > $a) {
        
        if ($a == $b && $b == $c) {
            return "Triângulo Equilátero";
        } elseif ($a == $b || $a == $c || $b == $c) {
            return "Triângulo Isósceles";
        } else {
            return "Triângulo Escaleno";
        }

    } else {
        return "Os valores informados não formam um triângulo";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lado1 = $_POST["lado1"];
    $lado2 = $_POST["lado2"];
    $lado3 = $_POST["lado3"];

    echo "<p>" . classificarTriangulo($lado1, $lado2, $lado3) . "</p>";
}
?>

</body>
</html>