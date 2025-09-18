<?php
$produtos = [
    [
        'nome' => 'TV',
        'preço' => 5600.00,
        'qtd'   => 8
    ],
    [
        'nome' => 'Notebook',
        'preço' => 3500.00,
        'qtd'   => 5
    ],
    [
        'nome' => 'Smartphone',
        'preço' => 2200.00,
        'qtd'   => 12
    ],
    [
        'nome' => 'Geladeira',
        'preço' => 4300.00,
        'qtd'   => 3
    ],
    [
        'nome' => 'Micro-ondas',
        'preço' => 800.00,
        'qtd'   => 10
    ]
];
$mensagem = "<h3>Produtos:</h3>";
$i = 0;
while ($i < count($produtos)) {
    $mensagem .= "Produto: {$produtos[$i]['nome']}<br>";
    $mensagem .= "Preço: R$:{$produtos[$i]['preço']}<br>";
    $mensagem .= "Qtd:{$produtos[$i]['qtd']}<br>";
    $i++;
}
echo $mensagem;

$mensagem = "<h3>Produtos com 10% de desconto:</h3>";
$i = 0;
$desconto = "";
foreach ($produtos as &$produto) {
    $desconto = $produto['preço'] * 0.10;
    $produto['preço'] -= $desconto;
}

 
$mensagem .= '<div class="etapa"><h2> Produtos com Desconto</h2>';
$mensagem .= "<ul>";
 
$i = 0;
while ($i < count($produtos)) {
   $mensagem .= "Produto: {$produtos[$i]['nome']}<br>";
    $mensagem .= "Preço: R$:{$produtos[$i]['preço']}<br>";
    $mensagem .= "Qtd:{$produtos[$i]['qtd']}<br>";
    $i++;
}
$mensagem .= "</ul></div>";
 
echo $mensagem;