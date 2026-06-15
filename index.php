<?php

session_start();

$versao = '0.3.0';

$palavras = [
    'COMPUTADOR' => 'Máquina utilizada para processar informações',
    'INTERNET' => 'Rede mundial de computadores',
    'SISTEMA' => 'Conjunto de elementos que trabalham juntos',
    'PROGRAMA' => 'Sequência de instruções executadas pelo computador',
    'TECLADO' => 'Dispositivo utilizado para digitação',
    'SERVIDOR' => 'Computador que fornece recursos para outros computadores'
];

/**
 * Inicia uma nova partida.
 */
function iniciarJogo(array $palavras): void
{
    $palavraSorteada = array_rand($palavras);

    $_SESSION['palavra'] = $palavraSorteada;
    $_SESSION['dica'] = $palavras[$palavraSorteada];
    $_SESSION['letras_tentadas'] = [];
}

/**
 * Monta a palavra mostrando somente as letras acertadas.
 */
function montarPalavraOculta(
    string $palavra,
    array $letrasTentadas
): string {
    $resultado = [];

    foreach (str_split($palavra) as $letra) {
        if (in_array($letra, $letrasTentadas, true)) {
            $resultado[] = $letra;
        } else {
            $resultado[] = '_';
        }
    }

    return implode(' ', $resultado);
}

/**
 * Conta quantas letras incorretas foram tentadas.
 */
function contarErros(
    string $palavra,
    array $letrasTentadas
): int {
    $erros = 0;

    foreach ($letrasTentadas as $letra) {
        if (strpos($palavra, $letra) === false) {
            $erros++;
        }
    }

    return $erros;
}

if (!isset($_SESSION['palavra'])) {
    iniciarJogo($palavras);
}

/*
 * Evita problemas caso a sessão tenha sido criada
 * antes da versão que adicionou as letras tentadas.
 */
if (!isset($_SESSION['letras_tentadas'])) {
    $_SESSION['letras_tentadas'] = [];
}

$mensagem = 'Escolha uma letra para realizar uma tentativa.';
$classeMensagem = 'mensagem';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['letra'])) {
    $letra = strtoupper(trim($_POST['letra']));

    $letraValida = preg_match('/^[A-Z]$/', $letra);

    if (!$letraValida) {
        $mensagem = 'A tentativa enviada não é uma letra válida.';
        $classeMensagem = 'mensagem erro';
    } elseif (
        in_array(
            $letra,
            $_SESSION['letras_tentadas'],
            true
        )
    ) {
        $mensagem = "A letra {$letra} já foi escolhida.";
        $classeMensagem = 'mensagem aviso';
    } else {
        $_SESSION['letras_tentadas'][] = $letra;

        if (strpos($_SESSION['palavra'], $letra) !== false) {
            $mensagem = "Boa! A letra {$letra} está na palavra.";
            $classeMensagem = 'mensagem sucesso';
        } else {
            $mensagem = "A letra {$letra} não está na palavra.";
            $classeMensagem = 'mensagem erro';
        }
    }
}

$palavra = $_SESSION['palavra'];
$dica = $_SESSION['dica'];
$letrasTentadas = $_SESSION['letras_tentadas'];

$palavraOculta = montarPalavraOculta(
    $palavra,
    $letrasTentadas
);

$quantidadeLetras = strlen($palavra);

$erros = contarErros(
    $palavra,
    $letrasTentadas
);

$alfabeto = range('A', 'Z');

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

        <p class="<?= htmlspecialchars($classeMensagem) ?>">
            <?= htmlspecialchars($mensagem) ?>
        </p>

        <p class="palavra">
            <?= htmlspecialchars($palavraOculta) ?>
        </p>

        <div class="informacoes">
            <p>
                Letras:
                <strong><?= $quantidadeLetras ?></strong>
            </p>

            <p>
                Erros:
                <strong><?= $erros ?></strong>
            </p>
        </div>

        <form method="POST" class="teclado">
            <?php foreach ($alfabeto as $letra): ?>
                <?php
                $letraJaTentada = in_array(
                    $letra,
                    $letrasTentadas,
                    true
                );

                $classeLetra = '';

                if ($letraJaTentada) {
                    if (strpos($palavra, $letra) !== false) {
                        $classeLetra = 'letra-correta';
                    } else {
                        $classeLetra = 'letra-incorreta';
                    }
                }
                ?>

                <button
                    type="submit"
                    name="letra"
                    value="<?= htmlspecialchars($letra) ?>"
                    class="<?= htmlspecialchars($classeLetra) ?>"
                    <?= $letraJaTentada ? 'disabled' : '' ?>
                >
                    <?= htmlspecialchars($letra) ?>
                </button>
            <?php endforeach; ?>
        </form>

        <p class="tentadas">
            <strong>Letras tentadas:</strong>

            <?php if (count($letrasTentadas) > 0): ?>
                <?= htmlspecialchars(
                    implode(', ', $letrasTentadas)
                ) ?>
            <?php else: ?>
                nenhuma
            <?php endif; ?>
        </p>
    </section>

    <footer>
        Versão <?= htmlspecialchars($versao) ?>
    </footer>
</main>

</body>
</html>