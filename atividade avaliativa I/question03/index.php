<?php


// Cardápio fixo
$cardapio = [
    1 => ['nome' => 'X-Burguer', 'preco' => 18.00],
    2 => ['nome' => 'X-Salada', 'preco' => 20.00],
    3 => ['nome' => 'Batata Frita', 'preco' => 15.00],
    4 => ['nome' => 'Refrigerante', 'preco' => 8.00],
    5 => ['nome' => 'Suco Natural', 'preco' => 10.00]
];

// Arrays para armazenar o pedido
$itensPedido = [];
$nomesProdutos = [];
$quantidades = [];
$precos = [];

$cliente = readline("Nome do cliente: ");

//criando um loop pro menu para ser possivel adicionar mais itens
$continuar = true;
while($continuar) {
 //exibe o cardapio
    echo "=== cardapio ===\n";
    foreach($cardapio as $codigo => $item){
        echo $codigo. " | " .$item['nome']. " | " .$item['preco'] . "\n";
    }

//selecionar o pedido
    do{
        echo "Informe o codigo do pedido: \n";
        $codigo = readline();

        if(!is_numeric($codigo)|| !isset($cardapio[$codigo])){
            echo"Codigo de produto nao encontrado";
        }else{
            $codigo = (int)$codigo;
            break;
        }
        //o proprio nome do is_numeric indica para o que ele foi feito
        //isset verifica se o 'codigo' realmente existe no cardapio, ao inves de usar um for para validar
}while(true);

//a quantidade de itens no "carrinho"
    do{
        echo "quantos quer adicionar?";
        $qtd = readline();
        if(!is_numeric($codigo)||$qtd <= 0){
            echo "Codigo invalido ou inexistente";
        }else{
            $qtd = (int)$qtd;
            break;
        }
    }while(true);

//pedido adicionado
        $itensPedido[] = [
            'nome' => $cardapio[$codigo]['nome'],
            'preco' => $cardapio[$codigo]['preco'],
            'qtd' => $qtd    
        ];

//se o usuario confirma, volta o menu e adiciona mais um item, se nao prossegue    
    echo"Deseja adicionar mais itens?(s/n) \n";
    $resp = strtolower(readline());
    $continuar = ($resp == 's');
//essa estrutura evita o uso de if...else
//strtolower converte tudo para letras minusculas
}
//calculando o total
$total = 0;
    foreach($itensPedido as $item){
        $total += $item['preco'] * $item['qtd'];
    }

    echo" Total: R$" .number_format($total, 2). "\n";
    //number_format é como se fosse um %f, o numero depois da variavel indica as casas decimais
    
    //pagamento
    do{
        echo"Valor pago: R$";
        $pago = (float)readline();

        if($pago < $total){
            echo "Ainda faltam R$" .number_format($total - $pago , 2). "\n";
        }
    }while($pago < $total);
    

    //devolvendo o troco
    $troco = $pago - $total;

    //nota fiscal
    echo "=== Notinha ===\n";
    echo " Cliente: " . $cliente . "\n";
    foreach($itensPedido as $item){
         echo $item['nome'] . " x" . $item['qtd'] . " = R$ " . 
         number_format($item['preco'] * $item['qtd'], 2) . "\n";
    }
    echo "Total: R$ " . number_format($total, 2) . "\n";
    echo "Pago: R$ " . number_format($pago, 2) . "\n";
    echo "Troco: R$ " . number_format($troco, 2) . "\n";


?>
