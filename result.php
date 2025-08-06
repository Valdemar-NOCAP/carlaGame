<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jogo de adivinhar o número | Resultado</title>

    <script src="https://kit.fontawesome.com/3d0e627258.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="./style.css">
</head>

<body>

    <div class="container">
        <div class="banner">
            <?php
            $guess = $_GET["guess"];
            $min = 0;
            $max = 10;
            $rand_number = mt_rand($min, $max);

            if ($guess == NULL) {
                echo "Chute um número entre $min e $max";
            } else {
                if ($guess == $rand_number) {
                    echo "<div class=\"icon\"><i class=\"fa-solid fa-face-smile-beam right\"></i><i class=\"fa-solid fa-trophy right\"></i></div>";
                    echo "<div class=\"result right\">Parabéns, você adivinhou! <br> É o número <strong>$guess</strong>.</div>";
                } else {
                    echo "<div class=\"icon\"><i class=\"fa-solid fa-face-frown wrong\"></i></div>";
                    echo "<div class=\"result wrong\">Lamento, não adivinhou. Digitou $guess, mas era o número <strong>$rand_number</strong>.</div>";
                }
            }
            ?>
            <button onclick="javascript:history.go(-1)" class="btn">Jogar de novo</button>
        </div>
    </div>

    <?php include_once "./footer.php" ?>

</body>
</html>