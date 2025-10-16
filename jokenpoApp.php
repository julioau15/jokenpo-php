<?php

$escolhaJogador;
$escolhaComputador;
$escolhaJogadorEscrita;
$escolhaComputadorEscrita;
$jogarNovamente;
$resultado;

function iniciarJogo(){
    echo "---------------------------\n";
    echo "********* JOKENPÔ *********\n";
    echo "---------------------------\n";
    echo "---- ESCOLHA SUA OPÇÃO ----\n";
    echo "|1 - PEDRA                |\n";
    echo "|2 - PAPEL                |\n";
    echo "|3 - TESOURA              |\n";
    echo "---------------------------\n";
    echo "---------------------------\n";
    
    receberDados();
}

function receberDados(){
    global $escolhaJogador;
    $escolhaJogador = (int)readline("ESCOLHA SUA OPÇÃO: ");
    if($escolhaJogador > 3 || $escolhaJogador < 1){
        echo "ESCOLHA UMA OPÇÃO VALIDA!\n";
        receberDados();
    }

    randomizarJogo();
}

function randomizarJogo(){
    global $escolhaComputador;

    $escolhaComputador = random_int(1,3);

    definirVencedor();
}

function definirVencedor(){
    global $escolhaComputador;
    global $escolhaJogador;
    global $resultado;
    if ($escolhaComputador == $escolhaJogador){
        $resultado = "VOCÊ EMPATOU!";
    }elseif($escolhaJogador == 1 && $escolhaComputador == 2 || $escolhaJogador == 2 && $escolhaComputador == 3 || $escolhaJogador == 3 && $escolhaComputador == 1){
        $resultado = "VOCÊ PERDEU!";
    }else{
        "VOCÊ GANHOU!";
    }

    exibirResultados();
}

function exibirResultados(){
    global $escolhaComputadorEscrita;
    global $escolhaJogadorEscrita;
    global $resultado;

    echo "---------------------------\n";
    echo " \n";
    echo "VOCÊ ESCOLHEU: $escolhaJogadorEscrita\n";
    echo "O COMPUTADOR ESCOLHEU: $escolhaComputadorEscrita\n";
    echo $resultado;
    echo " \n";
    echo "---------------------------\n";



    definirEscolhaEscrita();
}

function definirEscolhaEscrita(){
    global $escolhaComputadorEscrita;
    global $escolhaJogadorEscrita;
    global $escolhaComputador;
    global $escolhaJogador;

    if($escolhaJogador == 1){
        $escolhaJogadorEscrita = "PEDRA";
    }elseif($escolhaJogador == 2){
        $escolhaJogadorEscrita = "PAPEL";
    }else{
        $escolhaJogadorEscrita = "TESOURA";
    }

    if($escolhaComputador == 1){
        $escolhaComputadorEscrita = "PEDRA";
    }elseif($escolhaComputador == 2){
        $escolhaComputadorEscrita = "PAPEL";
    }else{
        $escolhaComputadorEscrita = "TESOURA";
    }

    reiniciarJogo();
}

function  reiniciarJogo() {
    global $jogarNovamente;
    $jogarNovamente = strtolower($jogarNovamente);

    $jogarNovamente = readline("QUER JOGAR NOVAMENTE? (S/N): ");

    if($jogarNovamente == "s" || $jogarNovamente == "S"){
        iniciarJogo();
    }elseif($jogarNovamente == "n" || $jogarNovamente == "N"){
        echo "OBRIGADO POR JOGAR\n";
    }else{
        echo "ESCOLHA UMA OPÇÃO VALIDA!\n";
        reiniciarJogo();
    }
}
        
         


iniciarJogo();
?>
