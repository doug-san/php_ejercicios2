<?php
function sumarPares($arr) {
    $suma = 0;
    foreach ($arr as $num) {
        if ($num % 2 == 0) { // si es par
            $suma += $num;
        }
    }
    return $suma;
}

$entrada = isset($_GET['nums']) ? explode(",", $_GET['nums']) : [1,2,3,4,5,6,7,8];
$resultado = sumarPares($entrada);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Suma de Pares</title>
<style>
    body { font-family: Arial; background:#f4f4f9; text-align:center; padding:30px; }
    input, button { padding:6px; margin:5px; }
    .caja { margin-top:20px; padding:15px; background:#00df9a; color:white; border-radius:8px; display:inline-block; }
</style>
</head>
<body>
    <h1>Suma de Números Pares</h1>
    <form method="get">
        <label>Ingresa números separados por coma:</label><br>
        <input type="text" name="nums" value="<?php echo implode(",", $entrada); ?>">
        <button type="submit">Sumar</button>
    </form>
    <div class="caja">
        <p><b>Array:</b> <?php echo implode(", ", $entrada); ?></p>
        <p><b>Suma de pares:</b> <?php echo $resultado; ?></p>
    </div>
</body>
</html>
