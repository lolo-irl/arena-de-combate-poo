<?php

require_once 'personagem.php';

class Tung extends Personagem {

    public function __construct($nome) {
        parent::__construct($nome, 150, 30, rand(3,5), rand(2,5));
    }

    public function atacar($inimigo) {
        $dano = rand(8, 15);
        $inimigo->receberDano($dano);

        echo $this->nome . " porretou, causando $dano de dano\n";
    }

    public function golpeSahur($inimigo) {
        $custo = 15;

        if (!$this->temMana($custo, 'Golpe Sahur')) return;

        $this->usarMana($custo);
        $dano = rand(12, 25);
        $inimigo->receberDano($dano);

        echo $this->nome . " usa Golpe Sahur em " . $inimigo->getNome() . " causando $dano de dano!\n";
    }

    public function getAcoes() {
        return [
            '1' => 'Atacar',
            '2' => 'Golpe Sahur (15 mana)',
            '3' => 'Defender',
        ];
    }

    public function executarAcao($acao, $alvo) {
        if ($acao === '1')     $this->atacar($alvo);
        elseif ($acao === '2') $this->golpeSahur($alvo);
        elseif ($acao === '3') $this->defender();
    }
}

//|    _           
//|   | |          
//|---| ||         
//    |_||         
//    | |      

?>
