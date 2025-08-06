<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="title" content="Jogo de adivinhar o número" />
    <meta
      name="description"
      content="Um jogo simples de adivinhar o número gerado aleatoriamente, com tentativas ilimitadas."
    />

    <title>Jogo de Adivinhar o Número</title>

    <script src="https://kit.fontawesome.com/3d0e627258.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="./style.css">
</head>
<body>

    <div class="container hidden">
        <header>
            <i class="fa-solid fa-face-smile icon"></i>
            <h1>
                Adivinhe o número aleatório entre 0 & 10
            </h1>
        </header>

        <div class="banner">
            <p class="label">Tente a sua sorte ↓</p>
            <form action="./result.php" method="get" class="formulario">
                <input type="number" name="guess" class="guess">
                <button type="submit" class="btn">Enviar</button>
            </form>

        </div>
    </div>

    <?php include_once "./footer.php" ?>

</body>
</html>