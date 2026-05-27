<?php
// Definição da "Data Source Name" (DSN):
// Indica o tipo de base de dados (mysql), o nome da BD (menu_site),
// o endereço do servidor (localhost) e a codificação de caracteres (utf8)
$con = "mysql:dbname=menu_site;host=localhost;charset=utf8";

// Utilizador padrão do MySQL no XAMPP (ambiente local)
$dbuser = "root";

// Palavra-passe padrão do MySQL no XAMPP (vazia)
$dbpass = "";

// Criação da instância PDO que abre efetivamente a conexão.
// A variável $pdo ficará disponível para ser usada noutros ficheiros para fazer consultas.
$pdo = new PDO($con, $dbuser, $dbpass);
?>