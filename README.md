# Jogo da Forca com PHP

Jogo da forca desenvolvido com PHP, HTML e CSS, sem utilização de banco de dados ou JavaScript.

Nesta abordagem, o sorteio da palavra, o processamento das tentativas, a verificação de vitória e derrota e o estado da partida são controlados no back-end.

## Objetivo

Demonstrar o desenvolvimento incremental de uma aplicação web utilizando:

* PHP;
* HTML;
* CSS;
* sessões;
* formulários;
* Git;
* GitHub;
* versionamento semântico;
* entregas de valor.

## Como funciona

As informações da partida são armazenadas na sessão do PHP.

Quando o jogador escolhe uma letra:

1. o navegador envia um formulário pelo método POST;
2. o PHP recebe e valida a tentativa;
3. o estado da partida é atualizado no servidor;
4. o navegador é redirecionado para a página inicial;
5. o servidor gera uma nova página HTML com o resultado.

O fluxo principal é:

`Navegador → POST → PHP → Redirecionamento → Nova página HTML`

Cada tentativa provoca uma requisição ao servidor e um novo carregamento da página.

## Tecnologias

* PHP;
* HTML5;
* CSS3;
* sessão do PHP;
* Git e GitHub.

## Como executar

1. Instale ou abra o XAMPP.
2. Coloque o projeto dentro da pasta `htdocs`.
3. Inicie o Apache.
4. Acesse:

`http://localhost/jogo-forca-php/`

## Funcionalidades

* sorteio de palavras;
* dicas;
* palavra oculta;
* teclado de letras;
* validação das tentativas;
* letras corretas e incorretas;
* desenho progressivo da forca;
* limite de seis erros;
* vitória e derrota;
* reinicialização da partida;
* armazenamento da partida em sessão;
* mensagens temporárias;
* prevenção de reenvio de formulários;
* interface responsiva;
* recursos básicos de acessibilidade.

## Versionamento

O projeto foi construído por entregas incrementais seguindo versionamento semântico.

| Versão | Entrega                                 |
| ------ | --------------------------------------- |
| v0.1.0 | Primeira interface visual               |
| v0.2.0 | Sorteio da palavra e geração dos traços |
| v0.3.0 | Tentativas e revelação das letras       |
| v0.4.0 | Vitória, derrota e forca progressiva    |
| v0.5.0 | Reinicialização da partida              |
| v1.0.0 | Primeira versão estável                 |

## Evidências da evolução

### v0.1.0

Primeira interface visual do jogo.

![Versão 0.1.0](docs/evidencias/v0.1.0.png)

### v0.2.0

Sorteio da palavra, dica e geração automática dos traços.

![Versão 0.2.0](docs/evidencias/v0.2.0.png)

### v0.3.0

Primeira versão interativa com tentativas processadas pelo PHP.

![Versão 0.3.0](docs/evidencias/v0.3.0.png)

### v0.4.0

Ciclo completo com vitória, derrota e desenho progressivo.

![Versão 0.4.0](docs/evidencias/v0.4.0.png)

### v0.5.0

Possibilidade de reiniciar a partida pela interface.

![Versão 0.5.0](docs/evidencias/v0.5.0.png)

### v1.0.0

Primeira versão estável, documentada e preparada para apresentação.

![Versão 1.0.0](docs/evidencias/v1.0.0.png)

## Versão atual

`v1.0.0`
