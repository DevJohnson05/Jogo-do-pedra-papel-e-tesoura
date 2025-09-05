<?php 
    class Resultado_da_partida {
        private $jogada_usuario;
        private $jogada_computador;

        public function __construct($jogada_usuario, $jogada_computador) {
            $this->jogada_usuario = $jogada_usuario;
            $this->jogada_computador = $jogada_computador;
        }

        public function determinar_vencedor() {
            if ($this->jogada_usuario === $this->jogada_computador) {
                return "Empate!";
            } elseif (
                ($this->jogada_usuario === 'Pedra' && $this->jogada_computador === 'Tesoura') ||
                ($this->jogada_usuario === 'Papel' && $this->jogada_computador === 'Pedra') ||
                ($this->jogada_usuario === 'Tesoura' && $this->jogada_computador === 'Papel')
            ) {
                return "Você venceu!";
            } else {
                return "O computador venceu!";
            }
        }
    }
?>