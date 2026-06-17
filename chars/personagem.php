<?php

abstract class Personagem {

    protected $nome;
    protected $vida;
    protected $mana;
    protected $vidaMax;
    protected $manaMax;
    protected $regenVida;
    protected $regenMana;
    protected $defendendo = false;

    public function __construct($nome, $vida, $mana, $regenVida, $regenMana) {
        $this->nome      = $nome;
        $this->vida      = $vida;
        $this->mana      = $mana;
        $this->vidaMax   = $vida;
        $this->manaMax   = $mana;
        $this->regenVida = $regenVida;
        $this->regenMana = $regenMana;
    }

    public function defender() {
        $this->defendendo = true;
        echo $this->nome . " assume postura defensiva! (regeneração dobrada e -40% de dano recebido)\n";
    }

    public function regenerar() {
        $vidaAntes = $this->vida;
        $manaAntes = $this->mana;

        $multiplicador = $this->defendendo ? 2 : 1;

        $this->vida = min($this->vida + $this->regenVida * $multiplicador, $this->vidaMax);
        $this->mana = min($this->mana + $this->regenMana * $multiplicador, $this->manaMax);

        $vidaRecuperada = $this->vida - $vidaAntes;
        $manaRecuperada = $this->mana - $manaAntes;

        if ($vidaRecuperada > 0 || $manaRecuperada > 0) {
            $sufixo = $this->defendendo ? ' (bônus de defesa)' : '';
            echo $this->nome . " regenera {$vidaRecuperada} de vida e {$manaRecuperada} de mana{$sufixo}.\n";
        }

        $this->defendendo = false;
    }

    public function receberDano($dano) {
        if ($this->defendendo) {
            $danoReduzido = (int)($dano * 0.6);
            echo "  -> {$this->nome} está se defendendo! Dano reduzido de {$dano} para {$danoReduzido}.\n";
            $dano = $danoReduzido;
        }

        $this->vida = max($this->vida - $dano, 0);
    }

    public function usarMana($custo) {
        $this->mana -= $custo;

        if ($this->mana < 0) {
            $this->mana = 0;
        }
    }

    protected function temMana($custo, $habilidade) {
        if ($this->mana < $custo) {
            echo $this->nome . " não tem mana suficiente para usar {$habilidade}!\n";
            return false;
        }

        return true;
    }

    public function restaurarVida($cura) {
        $this->vida = min($this->vida + $cura, $this->vidaMax);
    }

    public function restaurarMana($rest) {
        $this->mana = min($this->mana + $rest, $this->manaMax);
    }

    public function verificarAtordoamento() {
        return false;
    }

    public function exibirStatus() {
        echo "[ {$this->nome} | Vida: {$this->vida}/{$this->vidaMax} | Mana: {$this->mana}/{$this->manaMax} ]\n";
    }

    public function getNome() {
        return $this->nome;
    }

    public function getVida() {
        return $this->vida;
    }

    public function getMana() {
        return $this->mana;
    }

    abstract public function atacar($inimigo);
    abstract public function getAcoes();
    abstract public function executarAcao($acao, $alvo);
}

?>