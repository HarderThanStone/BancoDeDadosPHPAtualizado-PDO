<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "clientes";

try {
    // String de conexão (DSN) com charset definido para evitar erros de acentuação
    $con = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    
    // Configura o PDO para lançar exceções em caso de erro
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configura para que o retorno padrão seja sempre um array associativo
    $con->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Falha na conexão: " . $e->getMessage());
}
?>