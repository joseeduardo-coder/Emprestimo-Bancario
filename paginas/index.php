<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprestimo Bancario</title>
    <link rel="stylesheet" href="/estilos/estilo1.css">
</head>    
<body>

    <?php
    $bancoEmprestimo = [
        [    "idEmprestimo" => "ADett5894477111saddd02",
            "idcliente" => "3266",
            "valorTotal" => 3000,
            "dataContratacao" => "15/12/2026",
            "dataPagamento" => "todo dia 25 de cada mês",
            "parcelas" => 5,
            "quitado" => false,
            "parcelasRestantes" => 4
        ],
        [
            "idEmprestimo" => "BDett58584443saddd01",
            "idcliente" => "3367",
            "valorTotal" => 350000,
            "dataContratacao" => "15/12/2025",
            "dataPagamento" => "todo dia 20 de cada mês",
            "parcelas" => 12,
            "quitado" => true,
            "parcelasRestantes" => 0
        ]
    ];

    ?>
    <div class="paineis">
        <?php foreach ($bancoEmprestimo as $emprestimo): ?>
            
            <!-- Adiciona a classe 'quitado' se o empréstimo estiver pago -->
            <div class="card <?= $emprestimo["quitado"] ? "quitado" : "" ?>">
                <h3>Cliente #<?= $emprestimo["idcliente"] ?></h3>
                <p><strong>Contrato:</strong> <?= $emprestimo["idEmprestimo"] ?></p>
                <p><strong>Valor Total:</strong> R$ <?= number_format($emprestimo["valorTotal"], 2, ',', '.') ?></p>
                <p><strong>Contratação:</strong> <?= $emprestimo["dataContratacao"] ?></p>
                <p><strong>Pagamento:</strong> <?= $emprestimo["dataPagamento"] ?></p>
                <p><strong>Parcelas Restantes:</strong> <?= $emprestimo["parcelasRestantes"] ?> de <?= $emprestimo["parcelas"] ?></p>
                
                <p class="status">
                    <?= $emprestimo["quitado"] ? "✅ Quitado" : "⏳ Pendente" ?>
                </p>
            </div>

        <?php endforeach; ?>
    </div>
    
    
    

    


</body>

</html>