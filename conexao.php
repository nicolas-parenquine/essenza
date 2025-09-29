<?php
$host     = "projetoscti.com.br"; 
$port     = "54432";              
$dbname   = "eq6
ini2b";          // Seu banco de dados
$user     = "eq6ini2b";          // Seu usuário
$password = "eq62b753";          

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";

try {
    $pdo = new PDO($dsn);
    
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexão com o banco de dados PostgreSQL efetuada com sucesso!";

} catch (PDOException $e) {
    
    die("Erro na conexão com o banco de dados PostgreSQL: " . $e->getMessage());
}
?>