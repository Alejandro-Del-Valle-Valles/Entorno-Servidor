<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 03</title>
</head>
<body>
    <div>
        <b>Lista de Links de interés</b>
        <ul>
            <?php foreach($links as $k => $v): ?>
                <li><a href="<?= $v ?>"><?= $k?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>