<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$sabores = [
    ["nome" => "Mussarela",           "desc" => "Molho de tomate, mussarela e orégano",       "preco" => 42],
    ["nome" => "Calabresa",           "desc" => "Calabresa fatiada, cebola e mussarela",      "preco" => 46],
    ["nome" => "Portuguesa",          "desc" => "Presunto, ovo, cebola, ervilha e mussarela", "preco" => 50],
    ["nome" => "Frango com Catupiry", "desc" => "Frango desfiado e Catupiry cremoso",         "preco" => 52],
    ["nome" => "Margherita",          "desc" => "Mussarela, tomate fresco e manjericão",      "preco" => 48],
    ["nome" => "Quatro Queijos",      "desc" => "Mussarela, provolone, parmesão e Catupiry",  "preco" => 54],
];

echo json_encode($sabores, JSON_UNESCAPED_UNICODE);
