<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') { 
    if($_POST['operacao']=='soma'){
        $resultado = $_POST['numero_a'] + $_POST['numero_b'];
    }
    else if($_POST['operacao']=='subtracao'){
        $resultado = $_POST['numero_a'] - $_POST['numero_b'];
    }
     else if($_POST['operacao']=='multiplicacao'){
        $resultado = $_POST['numero_a'] * $_POST['numero_b'];
        }
     else if($_POST['operacao']=='divisao'){
        $resultado = $_POST['numero_a'] / $_POST['numero_b'];
    }
}




?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> O Resultado é: <?= $resultado ?> </h1>
</body>
</html>


