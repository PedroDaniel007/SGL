<?php
# API que retorna os confrontos do dia
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// não mostrar erros
error_reporting(~E_ALL & ~E_NOTICE & ~E_WARNING);

// autoload
include_once 'autoload.php';

try {
    // instanciar a classe
    $objChaves = new Chaves();
    // metodo para listar os confrontos do dia
    $confrontos = $objChaves->consultarConfrontosDoDia();
    // criar o header para JSON
    header('Content-Type: application/json');
    // gerar o JSON
    print json_encode($confrontos);
} catch (PDOException $e) {
    print json_encode(['error' => $e->getMessage()]);
}