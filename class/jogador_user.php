<?php 
    class JogadorUser {
        private $jogada;

        public function jogar() {
            echo "Escoçlha sua jogada: Pedra, Papel ou Tesoura?";
            $this->jogada = trim(fgets(STDIN));
            if (!in_array($this->jogada, ['Pedra', 'Papel', 'Tesoura'])) {
                echo "Jogada inválida. Tente novamente.\n";
                $this->jogar();
            }
            return $this->jogada;

        }
    }
?>