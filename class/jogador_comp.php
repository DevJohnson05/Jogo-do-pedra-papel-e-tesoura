<?php 
    class JogadorComp {
        private $jogadacomp;
        public function  __construct() {
            $this->jogar();
        }
        public function jogar() {
            // Implementação da lógica de jogo do computador
            $opcoes = ['Pedra', 'Papel', 'Tesoura'];
            $this->jogadacomp = $opcoes[array_rand($opcoes)];
            return $this->jogadacomp;

        }
    }
?>