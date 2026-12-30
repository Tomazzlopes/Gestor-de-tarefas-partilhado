<?php
// Preenche estes valores com os dados da base de dados criada no phpMyAdmin.
$database = ' u506280443_edutombd';
$username = 'u506280443_edutom';
$password = '5MUFOFNhaOm?';

// A DSN indica ao PDO o servidor, a base de dados e a codificação de caracteres.
$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $database
);

try {
    // Cria e devolve a ligação PDO para ser usada pela página que incluiu este ficheiro.
    return new PDO(
        $dsn,
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

} catch (PDOException $exception) {
    error_log('Nexo PDO connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Não foi possível ligar à base de dados. Verifica a configuração.');
}
