<?php 
    require_once 'class/jogador_user.php';
    require_once 'class/jogador_comp.php';
    require_once 'class/resultado_da_partida.php';

    $jogador_usuario = new JogadorUser();
    $jogada_do_usuario = $jogador_usuario->jogar();

    $jogador_computador = new JogadorComp();
    $jogada_do_computador = $jogador_computador->jogar();

    $resultado_partida = new Resultado_da_partida($jogada_do_usuario, $jogada_do_computador);
    $resultado = $resultado_partida->determinar_vencedor();

    echo "Sua jogada: $jogada_do_usuario\n";
    echo "Jogada do computador: $jogada_do_computador\n";
    echo $resultado . "\n";



   
?>