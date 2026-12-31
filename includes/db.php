<?php
// Lê os dados da base de dados das variáveis de ambiente do servidor.
// Assim, os nomes de utilizador e as palavras-passe não ficam guardados no Git.
$databaseHost = getenv('NEXO_DB_HOST');
$databaseName = getenv('NEXO_DB_NAME');
$databaseUser = getenv('NEXO_DB_USER');
$databasePassword = getenv('NEXO_DB_PASSWORD');

// Para ligar a base de dados, o colega deve definir as quatro variáveis no servidor.
if (
    $databaseHost === false
    || $databaseName === false
    || $databaseUser === false
    || $databasePassword === false
) {
    error_log('Nexo database settings are missing.');
    http_response_code(500);
    exit('A configuração da base de dados está incompleta. Contacta quem administra o servidor.');
}

// Monta a DSN com servidor, base de dados e codificação UTF-8.
$dsn = 'mysql:host=' . $databaseHost . ';dbname=' . $databaseName . ';charset=utf8mb4';

try {
    // Devolve uma ligação PDO para a página que incluir este ficheiro.
    return new PDO(
        $dsn,
        $databaseUser,
        $databasePassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    // Regista o detalhe no log do servidor sem o mostrar aos visitantes.
    error_log('Nexo PDO connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Não foi possível ligar à base de dados. Verifica a configuração do servidor.');
}
