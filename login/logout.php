<?php
// 1. Inicia/Retoma a sessão atual.
// É obrigatório chamar esta função antes de destruir a sessão, para o servidor saber O QUE destruir.
session_start();

// 2. Destrói todos os dados associados à sessão atual.
// Apaga as variáveis $_SESSION['user_id'], $_SESSION['role'], etc., efetivando o logout.
session_destroy();

// 3. Redireciona o utilizador de volta para a página de login.
// Como este ficheiro e o login.php estão na mesma pasta (/login), não é preciso usar "../".
header("Location: login.php");

// 4. Garante que o script para imediatamente de correr, prevenindo execução de código residual.
exit;
?>