<?php
//Acesso de permissões de controle de qualquer origem
header("Access-Control-Allow-Origin: *");
//Conteudo do tipo Json, e aceita caracteres pt-br
header("Content-Type: application/json; charset= UTF-8");
//Permitir que receba metodos POST e GET do requerimento do Angular+17
header("Access-Control-Allow-Methods: POST, GET");
//Tempo maximo de login 60 Minutos
header("Access-Control-Max-Age: 3600");
//
header("Access-Control-Allow-Headers: Content-Type, Acess-Control-Allow-Headers, Authorization, X-Requested-With");

//Incluir os arquivos de configuração e modelo;
require_once __DIR__ . "/config/DataBase.php";
require_once __DIR__ . "/models/User.php";

//Validação de CPF
function validarCPF($cpf)
{
    $cpf = preg_replace('/[^-9]/', '', $cpf);
    if (strlen($cpf) != 11) return false;
    return true;
}

$database = new DataBase();
$db = $database->conectar();

$user = new User($db);

$acao = $_GET['acao'] ?? '';
$request_method = $_SERVER["REQUEST_METHOD"];

//Pega os dados enviados no corpo da requisição (JSON)
$data = json_decode(file_get_contents("php://input"));

//Roteamento Simples

switch ($acao) {
    case 'teste':
        if($request_method == 'GET'){
            echo 'foi';
        } 
        break;
    case 'register':
        if ($request_method == 'POST') {
            if (
                !empty($data->nome) && !empty($data->email) &&
                !empty($data->cpf) && !empty($data->senhaHash) &&
                validarCPF($data->cpf)
            ) {
                if ($user->registrar($data->nome, $data->email, $data->cpf, $data->senhaHash)) {
                    http_response_code(201); // Created
                    echo json_encode(['message' => 'Usuário registrado com sucesso.']);
                } else {
                    http_response_code(400); // Bad Request
                    echo json_encode(['message' => 'Não foi possível registrar o usuário. Email ou CPF já existe.']);
                }
            } else {
                http_response_code(400);
                echo json_encode(['message' => 'Dados incompletos ou CPF inválido.']);
            }
        }
        break;

    case 'login':
        if ($request_method == 'POST') {
            if (!empty($data->email) && !empty($data->password)) {
                if ($user->login($data->email, $data->password)) {
                    http_response_code(200); // OK
                    echo json_encode(['message' => 'Login bem-sucedido.']);
                } else {
                    http_response_code(401); // Unauthorized
                    echo json_encode(['message' => 'Email ou senha inválidos.']);
                }
            } else {
                http_response_code(400);
                echo json_encode(['message' => 'Dados de login incompletos.']);
            }
        }
        break;

    default:
        http_response_code(404); // Not Found
        echo json_encode(['message' => 'Ação não encontrada.']);
        break;
}
