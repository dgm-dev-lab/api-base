<?php
// Certifique-se de que o Composer tenha sido executado e o autoload exista
require 'vendor/autoload.php';

// --- Configuração da Rota Principal do Flight Framework ---
Flight::route('/', function(){
    $db_host = 'db'; // 'db' é o nome do serviço MySQL no docker-compose.yml
    $db_name = 'flight_db';
    $db_user = 'user_app';
    $db_pass = 'password_app';

    try {
        // Tenta estabelecer a conexão PDO
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Mensagem de Sucesso (Será exibida no navegador se a conexão for OK)
        $response = [
            'status' => 'sucesso',
            'message' => 'Conexão com MySQL BEM-SUCEDIDA!',
            'php_version' => phpversion(),
            'framework' => 'Flight'
        ];
        
        // Exibe o resultado como JSON (Flight Framework)
        Flight::json($response);

    } catch (PDOException $e) {
        // Mensagem de Erro (Será exibida se houver falha na conexão)
        http_response_code(500); // Define o código de resposta HTTP como 500 (Erro Interno)
        Flight::json([
            'status' => 'erro',
            'message' => 'Erro de Conexão com MySQL: ' . $e->getMessage()
        ]);
    }
});

// Inicia o Flight Framework
Flight::start();
?>