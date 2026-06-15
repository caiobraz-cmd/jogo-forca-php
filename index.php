<?php

session_start();

$versao = '0.2.0';

$palavras = [
    'COMPUTADOR' => 'Máquina utilizada para processar informações',
    'INTERNET' => 'Rede mundial de computadores',
    'SISTEMA' => 'Conjunto de elementos que trabalham juntos',
    'PROGRAMA' => 'Sequência de instruções executadas pelo computador',
    'TECLADO' => 'Dispositivo utilizado para digitação',
    'SERVIDOR' => 'Computador que fornece recursos para outros computadores'
];

if (!isset($_SESSION['palavra'])) {
    $palavraSorteada = array_rand($palavras);

    $_SESSION['palavra'] = $palavraSorteada;
    $_SESSION['dica'] = $palavras[$palavraSorteada];
}

$palavra = $_SESSION['palavra'];
$dica = $_SESSION['dica'];

$quantidadeLetras = strlen($palavra);

$palavraOculta = implode(
    ' ',
    array_fill(0, $quantidadeLetras, '_')
);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Jogo da Forca — PHP</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="container">
    <header>
        <h1>Jogo da Forca</h1>

        <p class="abordagem">
            Jogo processado no back-end com PHP
        </p>
    </header>

    <section class="jogo">
        <div class="forca">
            <pre>
 +---+
 |   |
     |
     |
     |
=========
            </pre>
        </div>

        <p class="dica">
            <strong>Dica:</strong>
            <?= htmlspecialchars($dica) ?>
        </p>

        <p class="mensagem">
            A palavra foi sorteada pelo servidor.
        </p>

        <p class="palavra">
            <?= htmlspecialchars($palavraOculta) ?>
        </p>

        <p class="quantidade">
            A palavra possui
            <strong><?= $quantidadeLetras ?></strong>
            letras.
        </p>

        <button type="button" disabled>
            Escolher letra
        </button>
    </section>

    <footer>
        Versão <?= htmlspecialchars($versao) ?>
    </footer>
</main>

</body>
</html>