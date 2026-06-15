# Jogo da Forca com PHP

Jogo da forca desenvolvido utilizando PHP e HTML.

Nesta abordagem, o processamento da partida será realizado no back-end. Cada tentativa do jogador será enviada ao servidor, processada pelo PHP e devolvida como uma nova página HTML.

## Objetivo

Demonstrar o desenvolvimento incremental de uma aplicação utilizando:

- PHP;
- HTML;
- CSS;
- Git;
- GitHub;
- versionamento semântico;
- entregas de valor.

## Versão atual

### v0.3.0 — Tentativas de letras

Nesta versão, o usuário passou a interagir com o jogo por meio de formulários HTML processados pelo PHP.

Funcionalidades presentes:

- teclado com as letras do alfabeto;
- envio das tentativas pelo método POST;
- armazenamento das tentativas na sessão;
- revelação das letras corretas;
- contagem de tentativas incorretas;
- bloqueio visual das letras já utilizadas;
- mensagens de acerto e erro;
- listagem das letras tentadas.

Cada tentativa é enviada ao servidor e provoca o carregamento de uma nova página HTML.

### v0.2.0 — Sorteio e palavra oculta

Nesta versão, o PHP passou a sortear uma palavra e gerar automaticamente sua representação oculta.

Funcionalidades presentes:

- lista de palavras e dicas;
- sorteio de uma palavra pelo PHP;
- armazenamento da palavra na sessão;
- exibição da dica;
- geração automática dos traços;
- exibição da quantidade de letras;
- manutenção da palavra ao atualizar a página.

A seleção e a validação das letras serão adicionadas nas próximas versões.

### v0.1.0 — Primeira interface

Primeira entrega visual do projeto.

Funcionalidades presentes:

- página inicial;
- título do jogo;
- representação inicial da forca;
- representação visual da palavra oculta;
- identificação da abordagem em PHP;
- exibição da versão atual.

A interação com o jogo será implementada nas próximas versões.

## Como executar

1. Coloque o projeto dentro da pasta `htdocs` do XAMPP.
2. Inicie o Apache pelo painel do XAMPP.
3. Acesse:

`http://localhost/jogo-forca-php/`

## Evidências da evolução

### v0.1.0

Primeira interface visual do jogo.

![Evidência da versão 0.1.0](docs/evidencias/v0.1.0.png)

### v0.2.0

O servidor agora sorteia uma palavra, apresenta sua dica e gera automaticamente a representação oculta.

![Evidência da versão 0.2.0](docs/evidencias/v0.2.0.png)

### v0.3.0

Primeira versão interativa. O jogador pode escolher letras e acompanhar os acertos e erros processados pelo PHP.

![Evidência da versão 0.3.0](docs/evidencias/v0.3.0.png)