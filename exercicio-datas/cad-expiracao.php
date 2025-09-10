<?php 
    date_default_timezone_set("America/Sao_Paulo");

    $dataCadastro = new DateTime();
    $dataExpiracao = new DateTime();

    $dataExpiracao = $dataCadastro->modify("+30 days");
    $tempoRestante = $dataCadastro->diff($dataExpiracao)->days;

    echo "Data de expiração do seu cadastro: ".$dataExpiracao->format("d/m/y");
    echo "<br>";
    echo "Faltam " .$tempoRestante. " dias para o vencimento da conta.";
    ?>