<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <pre>
        <?php
            require_once 'ContaBanco.php';
            // Miguel
            $p1 = new ContaBanco();
            // Josiane
            $p2 = new ContaBanco();
            $p1->abrirConta("CC");
            $p1->setDono("Miguel");
            $p1->setNumConta(1105);
            $p2->abrirConta("CP");
            $p2->setDono("Josiane");
            $p2->setNumConta(2012);


            $p1->depositar(350);
            $p2->depositar(500);

            $p1->sacar(388);
            $p2->sacar(630);
            // $p2->sacar(100);

            $p1->pagarMensal();
            $p2->pagarMensal();

            $p1->fecharConta();
            $p2->fecharConta();

            print_r($p1);
            print_r($p2);

        ?>
    </pre>
</body>
</html>