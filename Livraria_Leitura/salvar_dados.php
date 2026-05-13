<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // RECEBER DADOS
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');
    // MONTAR ARRAY
    $contato = [
        "nome" => $nome,
        "email" => $email,
        "cidade" => $cidade,
        "estado" => $estado,
        "mensagem" => $mensagem,
        "data_envio" => date("Y-m-d H:i:s")
    ];
    // DEFINIR CAMINHO
    $arquivo = 'dados.json';
    // LER ARQUIVO
    if (file_exists($arquivo)) {
        $json = file_get_contents($arquivo);
        $dados = json_decode($json, true);
        if (!is_array($dados)) {
            $dados = [];
        }
    } else {
        $dados = [];
    }
    // ADICIONAR CONTATO
    $dados[] = $contato;
    // SALVAR NO ARQUIVO
    file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    // REDIRECIONAR E MOSTAR MENSAGEM
    header("Location: contato.php?sucesso=1");
    exit;
} else {
    // REDIRECIONAR E BLOQUEAR ACESSO
    header("Location: contato.php");
    exit;
}
?>
