<?php
 
require_once 'chars/auramonster.php';
require_once 'chars/tung.php';

function lerOpcao($opcoesValidas) {
    while (true) {
        $entrada = trim(fgets(STDIN));
 
        if (in_array($entrada, $opcoesValidas)) {
            return $entrada;
        }
 
        echo "Opção inválida! Tente novamente: ";
    }
}
 
function escolherPersonagem($numeroJogador) {
    echo "\nJogador $numeroJogador, escolha seu personagem:\n";
    echo "[1] Tung Tung Tung Sahur\n";
    echo "[2] Aura Monster\n";
 
    $opcao = lerOpcao(['1', '2']);
 
    if ($opcao === '1') {
        return new Tung("Jogador $numeroJogador");
    } else {
        return new Aura("Jogador $numeroJogador");
    }
}
 
function pedirAcao($personagem) {
    $acoes = $personagem->getAcoes();
 
    echo "Escolha uma ação:\n";
 
    foreach ($acoes as $key => $descricao) {
        echo "[$key] $descricao\n";
    }
 
    return lerOpcao(array_keys($acoes));
}
 
function processarTurno($atacante, $defensor) {
    echo "\n-- Vez de {$atacante->getNome()} --\n";
 
    $acao = pedirAcao($atacante);
    $atacante->executarAcao($acao, $defensor);
    $atacante->regenerar();
}
 
function exibirStatus($j1, $j2) {
    $j1->exibirStatus();
    $j2->exibirStatus();
}
 
function exibirResultado($j1, $j2) {
    echo "\n========== FIM DE BATALHA ==========\n";
 
    if ($j1->getVida() > 0 && $j2->getVida() <= 0) {
        echo "{$j1->getNome()} venceu!\n";
    } elseif ($j2->getVida() > 0 && $j1->getVida() <= 0) {
        echo "{$j2->getNome()} venceu!\n";
    } else {
        echo "Empate! Ambos caíram ao mesmo tempo.\n";
    }
}

$j1 = escolherPersonagem(1);
$j2 = escolherPersonagem(2);
 
echo "\n=== BATALHA: {$j1->getNome()} VS {$j2->getNome()} ===\n";
 
$turno = 1;
 
while ($j1->getVida() > 0 && $j2->getVida() > 0) {
 
    echo "\n========== TURNO $turno ==========\n";
    exibirStatus($j1, $j2);
 
    processarTurno($j1, $j2);
    if ($j2->getVida() <= 0) break;
 
    processarTurno($j2, $j1);
 
    $turno++;
}
 
exibirResultado($j1, $j2);