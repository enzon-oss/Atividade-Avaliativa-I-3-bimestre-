<?php
$alunos = [];


    for($i = 0; $i < 3; $i++){

        $nome = readline("Aluno ".($i+1). ":");
        $notas = [];
        $soma = 0;

            for($j = 0; $j < 3; $j++){

                $nota = (float)readline("Nota ".($j+1). ":");
                $notas[] = $nota;
                $soma += $nota;

        }
        $media = $soma/3;

        $alunos [] = [
            'nome' => $nome,
            'notas' => $notas,
            'media' => $media
        ];
    };
    //exibindo as medias
    usort($alunos, function($a, $b){
        return $b['media'] <=> $a['media'];//ordena do maior para o menor
    });
    /*como o usort funciona:
    A função usort ordena um array com base em uma função de comparação.
     No caso, a função compara as médias dos alunos e os ordena do maior para o menor.
    */

    foreach($alunos as $posicao => $aluno){
        echo ($posicao + 1)."º aluno " .$aluno['nome'].
            " - Media: " .number_format($aluno['media'], 2). "\n";
        echo "  Notas: " .implode(", ", $aluno['notas']). "\n\n"; 
    }
    /*como funciona o foreach:
O foreach é uma estrutura de controle que itera sobre cada elemento de um array.
    */
?>