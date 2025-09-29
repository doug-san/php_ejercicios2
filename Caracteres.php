<?php
function frecuenciaCaracteres($texto) {
    $freq = [];
    for ($i = 0; $i < strlen($texto); $i++) {
        $char = $texto[$i];
        if ($char !== " ") { // ignorar espacios
            $freq[$char] = isset($freq[$char]) ? $freq[$char] + 1 : 1;
        }
    }
    return $freq;
}

$cadena = isset($_GET['texto']) ? $_GET['texto'] : "hola mundo";
$frecuencia = frecuenciaCaracteres($cadena);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Frecuencia de Caracteres</title>
<style>
    body { font-family: Arial; background:#f4f4f9; text-align:center; padding:30px; }
    input, button { padding:6px; margin:5px; }
    table { margin:20px auto; border-collapse: collapse; }
    td, th { border:1px solid #ddd; padding:8px; }
    th { background:#00df9a; color:white; }
</style>
</head>
<body>
    <h1>Frecuencia de Caracteres</h1>
    <form method="get">
        <label>Ingresa un texto:</label><br>
        <input type="text" name="texto" value="<?php echo htmlspecialchars($cadena); ?>">
        <button type="submit">Analizar</button>
    </form>
    <table>
        <tr><th>Carácter</th><th>Frecuencia</th></tr>
        <?php foreach ($frecuencia as $char => $count): ?>
            <tr><td><?php echo $char; ?></td><td><?php echo $count; ?></td></tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
