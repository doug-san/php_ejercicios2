<?php
function generarPiramide($filas) {
    $patron = "";
    for ($i = 1; $i <= $filas; $i++) {
        // espacios a la izquierda
        $patron .= str_repeat("&nbsp;", $filas - $i);
        // asteriscos
        $patron .= str_repeat("*", 2 * $i - 1);
        $patron .= "<br>";
    }
    return $patron;
}

$filas = isset($_GET['n']) ? intval($_GET['n']) : 5;
$piramide = generarPiramide($filas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pirámide</title>
<style>
    body { font-family: monospace; background:#f4f4f9; text-align:center; padding:30px; }
    input, button { padding:6px; margin:5px; }
    .caja { margin-top:20px; display:inline-block; background:#00df9a; color:white; padding:15px; border-radius:8px; text-align:center; }
</style>
</head>
<body>
    <h1>Pirámide de Asteriscos</h1>
    <form method="get">
        <label>Número de filas:</label>
        <input type="number" name="n" min="1" value="<?php echo $filas; ?>">
        <button type="submit">Generar</button>
    </form>
    <div class="caja">
        <?php echo $piramide; ?>
    </div>
</body>
</html>
