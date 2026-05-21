<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        <?php
        require_once 'Cachorro.php';
        require_once 'Lobo.php';
            // $c = new Mamifero();
            $c = new Cachorro();

            $c->reagirFrase("Olá");
            $c->reagirFrase("Vai Apanhar!");
            $c->reagirHora(11, 45);
            $c->reagirHora(21, 00);
            $c->reagirDono(true);
            $c->reagirDono(false);
            $c->reagirIdadePeso(2, 12.5);
            $c->reagirIdadePeso(17, 4.5);


            


        ?>
    </h1>
</body>
</html>