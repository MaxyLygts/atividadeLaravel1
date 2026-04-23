<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view ('welcome');
});

Route::get('/welcome', function () {
    return ('<h1>OLA MUNDO</h1>');
});

Route::get('/numero', function () {
    $n1 = 10;
    $n2 = 5;
    $resultado = $n1 + $n2;
    return ("A soma de $n1 e $n2 é igual a" . $resultado);
});

Route::get('/soma/{n1}/{n2}', function ($n1, $n2) {
    $resultado = $n1 + $n2;
    return ['resultado' => $resultado];
});

// Esse arquivo serve como uma rota para os demais arquivos, tudo é necessario que você indique o caminho depois de ::get('/caminho que deseja')
// '/' rota do arquivo, exemplo /login ele vai procurar um arquivo chamado login. É necessário colocar login em Return view também
// return - retorna tudo que está em parenteses, no caso sem view retorna apenas a palavra 'welcome'
// view - pasta view, que mostra o caminho do arquivo para ser retornado, no caso retorna a pagina 'welcome'
// para importar valores será necessario colocar as variaveis no caminho ::get adicionando {$variavel} para as variaveis ::get('/soma/{n1}/{n2}') - será
// necessario colocar valores onde está {$n1} e {$n2}
// e criando uma função para as variaveis , function ($n1, $n2) {}