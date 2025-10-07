<?php
#API que altera os dados do lutador

//não mostrar erros
error_reporting(~E_ALL & ~E_NOTICE & ~E_WARNING);

//autoload
include_once 'autoload.php';

if (isset($_GET['id_lutador']) and isset($_GET['nome']) and isset($_GET['altura'])) {
    //o lutador e o id foram passados como parametros
    try {
        //instanciar da classe
        $objLutador = new Lutador();
        //invocar o método alterar
        $objLutador->alterarLutador($_GET['id_lutador'], $_GET['nome'], $_GET['altura']);
        //gerar o JSON
        print json_encode(['sucesso' => true]);
    } catch (PDOException $e) {
        //erro ao alterar
        print json_encode(['error' => $e->getMessage()]);
    }

} else {
    //o autor e o id nao foi passado no parametro
    print json_encode(['error' => "O nome e o id do lutador sao obrigatório!"]);
}
