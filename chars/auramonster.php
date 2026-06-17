<?php

require_once 'personagem.php';

class Aura extends Personagem {

    public function __construct($nome) {
        parent::__construct($nome, 100, 100, rand(4,6), rand(8,10));
    }

    public function atacar($inimigo) {
        $dano = rand(8, 12);
        $inimigo->receberDano($dano);

        echo $this->nome . " atacou, causando $dano de dano\n";
    }

    public function bolaFogo($inimigo) {
        $custo = 25;

        if (!$this->temMana($custo, 'Bola de Fogo')) return;

        $this->usarMana($custo);
        $dano = rand(16, 22);
        $inimigo->receberDano($dano);

        echo $this->nome . " conjura uma Bola de Fogo em " . $inimigo->getNome() . " causando $dano de dano!\n";
    }

    public function drenarVida($inimigo) {
        $custo = 40;

        if (!$this->temMana($custo, 'Drenar Vida')) return;

        $this->usarMana($custo);
        $dano = rand(10, 18);
        $cura = $dano;

        $inimigo->receberDano($dano);
        $this->restaurarVida($cura);

        echo $this->nome . " usa Drenar Vida em " . $inimigo->getNome() . "\n";
        echo "  -> Causa $dano de dano e recupera $cura de vida!\n";
    }

    public function getAcoes() {
        return [
            '1' => 'Atacar',
            '2' => 'Bola de Fogo (25 mana)',
            '3' => 'Drenar Vida (40 mana)',
            '4' => 'Defender',
        ];
    }

    public function executarAcao($acao, $alvo) {
        if ($acao === '1')     $this->atacar($alvo);
        elseif ($acao === '2') $this->bolaFogo($alvo);
        elseif ($acao === '3') $this->drenarVida($alvo);
        elseif ($acao === '4') $this->defender();
    }
}

//     __
//    (_')  |
// |---|---|
//|    |__    ___
//     |  |__|   |
//     |__|      |
//   __|         |
//  |____________|

?>