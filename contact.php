<?php
// Recebe o formulário de contato do site e envia direto para o e-mail do ROSEONE PSI,
// sem depender do aplicativo de e-mail do visitante.
header('Content-Type: application/json; charset=utf-8');

$destino = 'contato@roseone.com.br';

function campo($nome) {
    return isset($_POST[$nome]) ? trim(strip_tags($_POST[$nome])) : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'erro' => 'Método não permitido.']);
    exit;
}

// Campo-armadilha: bots costumam preencher campos invisíveis como este.
if (campo('site_web') !== '') {
    echo json_encode(['ok' => true]);
    exit;
}

$nome = campo('nome');
$email = campo('email');
$crp = campo('crp');
$perfil = campo('perfil');
$mensagem = campo('mensagem');

if ($nome === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'erro' => 'Preencha nome e um e-mail válido.']);
    exit;
}

$assunto = 'ROSEONE PSI: ' . ($perfil !== '' ? $perfil : 'Novo contato pelo site');

$corpo = "Nome: {$nome}\n";
$corpo .= "E-mail: {$email}\n";
$corpo .= 'CRP: ' . ($crp !== '' ? $crp : 'Não informado') . "\n";
$corpo .= 'Perfil: ' . ($perfil !== '' ? $perfil : 'Não informado') . "\n\n";
$corpo .= ($mensagem !== '' ? $mensagem : 'Quero saber mais sobre o ROSEONE PSI.');

$headers = "From: ROSEONE PSI <nao-responda@roseone.com.br>\r\n";
$headers .= "Reply-To: {$nome} <{$email}>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$enviado = @mail($destino, '=?UTF-8?B?' . base64_encode($assunto) . '?=', $corpo, $headers);

if ($enviado) {
    echo json_encode(['ok' => true]);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'erro' => 'Não foi possível enviar agora. Tente novamente em instantes.']);
}
