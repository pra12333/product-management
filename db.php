<?php

try{
    $dsn = 'mysql:host=localhost; dbname=product_system;charset=utf8';
    $username = 'root';
    $password = 'root';
    $option = [
        PDO:: ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO:: ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $PDO = new PDO($dsn, $username,$password,$option);
    // echo "Database connection successful";
} catch (PDOException $e) {
    echo "Database connection failed" . $e->getMessage();
}