<?php

$conn = new mysqli("localhost", "root", "", "ecommerce");
if ($conn->connect_error) {
    die("Erro: " .$conn->connect_error);
}
?>