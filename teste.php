<?php
if (function_exists('mysqli_connect')) {
    echo "MySQLi está funcionando!";
} else {
    echo "MySQLi NÃO está habilitado.";
}
?>