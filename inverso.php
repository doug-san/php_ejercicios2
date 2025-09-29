<?php
function invertirArray($arr) {
    return array_reverse($arr); // función de PHP que invierte un array
}

// Si el usuario pasa números, los usamos; sino usamos un ejemplo
$entrada = isset($_GET['nums']) ? explode(",", $_GET['nums']) : [1,2,3,4,5];
$resultado = invertirArray($entrada);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Invertir Array</title>
<style>
    body { font-family: Arial; background:#f4f4f9; text-align:center; padding:30px; }
    input, button { padding:6px 10px; margin:5px; }
    .caja { margin-top:20px; padding:15px; background:#00df9a; color:white; border-radius:8px; display:inline-block; }
</style>
</head>
<body>
    <h1>Invertir un Array</h1>
    <form method="get">
        <label>Ingresa números separados por coma:</label><br>
        <input type="text" name="nums" value="<?php echo implode(",", $entrada); ?>">
        <button type="submit">Invertir</button>
    </form>
    <div class="caja">
        <p><b>Original:</b> <?php echo implode(", ", $entrada); ?></p>
        <p><b>Invertido:</b> <?php echo implode(", ", $resultado); ?></p>
    </div>
</body>
</html>
