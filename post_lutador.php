<?php
#API para inserir lutador

//não mostrar erros
error_reporting(~E_ALL & ~E_NOTICE & ~E_WARNING);

//autoload
include_once 'autoload.php';
//public function inserirLutador($nome, $altura, $id_equipe, $id_modalidade, $id_categoria, $id_classe, $id_sexo, $imagem){

//verificar se o lutador foi passado como paramento
if (isset($_GET['nome']) and isset($_GET['altura']) and isset($_GET['id_equipe']) and isset($_GET['id_modalidade']) and isset($_GET['id_categoria']) and isset($_GET['id_classe']) and isset($_GET['id_sexo']) and isset($_GET['imagem'])) {
    //o autor foi passado como parametro
    try {
        //instanciar a classe
        $objLutador = new Lutador();
        //invocar o método inserir
        $objLutador->inserirLutador(
            $_GET['nome'],
            $_GET['altura'],
            $_GET['id_equipe'],
            $_GET['id_modalidade'],
            $_GET['id_categoria'],
            $_GET['id_classe'],
            $_GET['id_sexo'],
            $_GET['imagem']
        );
        //gerar o JSON
        print json_encode(['sucesso' => true]);

    } catch (PDOException $e) {
        //erro ao inserir
        print json_encode(['error' => $e->getMessage()]);
    }

} else {
    //o autor nao passado como parametro
    print json_encode(['error' => "O nome do lutador é obrigatório!"]);
}
