<?php
    echo "informe as 3 notas do aluno para calcular a media \n";
    $nota1 = readline("Informe a primeira nota: ");
    $nota2 = readline("Informe a segunda nota: ");
    $nota3 = readline("Informe a terceira nota: ");

    /*calculo da media*/
    $media = ($nota1 + $nota2 + $nota3) / 3;

    switch (true) {
        case($media >= 7):
            echo "Voce foi aprovado, sua media foi: " . $media . "\n";
            break;
        case($media >=5):
            echo "Voce esta de recuperacao, sua media foi: " . $media . "\n";
            break;
        default:
            echo "Voce foi reprovado, sua media foi: " . $media . "\n";
            break;
    }
?>