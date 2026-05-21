<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula 02 - POO</title>
</head>
<body>
    <?php 
        require_once 'Caneta.php';
        $c1 = new Caneta;
        $c1->cor = "Roxo";
        $c1->ponta = 0.5;
        // $c1->tampada = false;
        $c1->tampar();

        print_r($c1);
        echo "</br>";
        
        $c2 = new Caneta;
        $c2->cor = "Azul";
        $c2->carga = 50;
        $c2->tampar();

        print_r($c2);

        // Mostra o status
        // var_dump($c1);
    ?>
</body>
</html>