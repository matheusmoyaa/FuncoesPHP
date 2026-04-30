<!DOCTYPE html>
<html>
<head>
    <title>Decaimento Radioativo</title>
</head>
<body>

<form method="post">
    Massa inicial:
    <input type="number" step="0.01" name="massa" required>
    <button type="submit">Calcular</button>
</form>

<?php
function calcularTempo($massa) {
    $tempo = 0;

    while ($massa >= 0.10) {
        $massa = $massa * 0.75; 
        $tempo += 30; 
    }

    return "Tempo necessário: " . $tempo . " segundos";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $massa = $_POST["massa"];
    echo "<p>" . calcularTempo($massa) . "</p>";
}
?>

</body>
</html>