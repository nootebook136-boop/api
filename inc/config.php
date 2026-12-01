<?php

$host = getenv("DB_HOST");
$usuario = getenv("DB_USER");
$senha = getenv("DB_PASSWORD");
$banco = getenv("DB_NAME");
$porta = (int) (getenv("DB_PORT") ?: 3306);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conexao = mysqli_init();

    mysqli_options($conexao, MYSQLI_OPT_CONNECT_TIMEOUT, 15);

    mysqli_ssl_set(
        $conexao,
        null,
        null,
        "/etc/ssl/certs/ca-certificates.crt",
        null,
        null
    );

    mysqli_real_connect(
        $conexao,
        $host,
        $usuario,
        $senha,
        $banco,
        $porta,
        null,
        MYSQLI_CLIENT_SSL
    );

    $conexao->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {

    error_log("Código MySQL: " . $e->getCode());
    error_log("Erro MySQL: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao conectar ao banco de dados."
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

?>
