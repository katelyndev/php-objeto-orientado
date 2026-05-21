<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula POO - 004</title>
</head>
<body>
    <pre>
        <?php
            require_once 'Caneta.php';
            $c1 = new Caneta("BIC", "AZUL", 0.5 );
            $c2 = new Caneta("KKK", "verde,", 1.0);
            
            print_r($c1);
            print_r($c2);


            // $c1->setModelo("BIC");
            // Consegue acessar pelo modelo por que é público
            // $c1->modelo = "NIC";
            // Acessando algo privado via metodo set
            // $c1->setPonta(0.50);
            // print_r($c1);
            // echo "Eu tenho uma caneta {$c1->getModelo()} de ponta {$c1->getPonta()}";
        ?>
    </pre>
</body>
</html>