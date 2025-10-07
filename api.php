<?php
//definir o cabecalho como arquivo json
header("Content-Type: application/json");

//não mostrar erros
error_reporting(~E_ALL & ~E_NOTICE & ~E_WARNING);

// Define um token estático para exemplo
define('API_TOKEN', '781e5e245d69b566979b86e28d23f2c7');

// Função para verificar se o token enviado é válido
function verificarToken($headers) {
    if (!isset($headers['Authorization'])) {
        return false;
    }

    // O formato esperado é: "Authorization: Bearer TOKEN"
    $authHeader = $headers['Authorization'];
    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $token = $matches[1];
        return $token === API_TOKEN;
    }

    return false;
}

// Captura os headers da requisição
$headers = getallheaders();

// Verifica o token
if (!verificarToken($headers)) {
    http_response_code(401);
    print json_encode(['erro' => 'Token inválido ou ausente.']);
    exit;
}

//Se chegou até aqui, o token é válido



//autoload
include_once 'autoload.php';

//capturar o tipo de ação da api: get, post, put ou delete
$method = $_SERVER['REQUEST_METHOD'];

//dados recebidos como parametro
$input = json_decode(file_get_contents('php://input'), true);

//selecionar o methodo
switch ($method) {
    case 'GET':
        //consultar
        try {
            //instanciar a classe
            $objLutador = new Lutador();
            //metodo para listar autores
            $lutadores = $objLutador->consultarGeral($input['palavra']);
            //gerar o JSON
            print json_encode($lutadores);

        } catch (PDOException $e) {
            print json_encode(['error' => $e->getMessage()]);
        }
        break;

    case 'POST':
        //verificar se o autor foi passado como paramento
        if (isset($input['nome']) and isset($input['altura'])and isset($input['id_equipe']) and isset($input['id_modalidade']) and isset($input['id_categoria']) and  isset($input['id_classe']) and isset($input['id_sexo']) and isset($input['imagem'])) {
            //o autor foi passado como parametro
            try {
                //instanciar a classe
                $objLutador = new Lutador();
                //invocar o método inserir
                $objLutador->inserirLutador($input['nome'], $input['altura'], $input['id_equipe'], $input['id_modalidade'], $input['id_categoria'], $input['id_classe'], $input['id_sexo'], $input['imagem'] );
                //gerar o JSON
                print json_encode(['sucesso' => true]);

            } catch (PDOException $e) {
                //erro ao inserir
                print json_encode(['error' => $e->getMessage()]);
            }

        } else {
            //o autor nao passado como parametro
            print json_encode(['error' => "O nome do Lutador é obrigatório!"]);
        }
        break;

    case 'PUT':
        //alterar
        if (isset($input['id_lutador']) and isset($input['nome']) and isset($input['altura'])) {
            //o autor e o id foram passados como parametros
            try {
                //instanciar da classe
                $objLutador = new Lutador();
                //invocar o método alterar
                $objLutador->alterarLutador($input['id_lutador'], $input['nome'], $input['altura']);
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
        break;

    case 'DELETE':
        //excluir
        //verificar se o id foi passado no parametro
        if (isset($input['id_lutador'])) {
            //o id foi passado no parametro
            try {
                //instanciar da classe
                $objLutador= new Lutador();
                //invocar o método excluir
                $objLutador->excluirLutador($input['id_lutador']);
                //gerar o JSON
                print json_encode(['sucesso' => true]);
            } catch (PDOException $e) {
                //erro ao excluir
                print json_encode(value: ['error' => $e->getMessage()]);
            }

        } else {
            //o id nao foi passado no parametro
            print json_encode(['error' => "O id_lutador é obrigatório!"]);
        }
        break;

    default:
        //erro
        print "METODO NÃO ENCONTRADO!";
        break;
}
