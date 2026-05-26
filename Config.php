<?php
class Config {
    private static $pdo = null;

    private static function carregarEnv() {
        $caminhoEnv = __DIR__ . '/.env';
        if (!file_exists($caminhoEnv)) {
            throw new Exception("Arquivo .env não encontrado.");
        }
        $linhas = file($caminhoEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($linhas as $linha) {
            if (strpos(trim($linha), '#') === 0) continue;
            list($chave, $valor) = explode('=', $linha, 2);
            $_ENV[trim($chave)] = trim($valor);
        }
    }

    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                self::carregarEnv();
                
                $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
                $dbname = $_ENV['DB_NAME'] ?? 'biblioteca_db';
                $user = $_ENV['DB_USER'] ?? 'root';
                $pass = $_ENV['DB_PASS'] ?? '';

                $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
                
                $opcoes = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false, 
                ];

                self::$pdo = new PDO($dsn, $user, $pass, $opcoes);
            } catch (Exception $e) {
                self::registrarLog($e->getMessage());
                die("Erro interno no servidor. Por favor, tente novamente mais tarde.");
            }
        }
        return self::$pdo;
    }

    public static function registrarLog($mensagem) {
        $diretorioLogs = __DIR__ . '/logs';
        if (!is_dir($diretorioLogs)) {
            mkdir($diretorioLogs, 0777, true);
        }
        $arquivoLog = $diretorioLogs . '/app.log';
        $dataHora = date('Y-m-d H:i:s');
        $logFormatado = "[$dataHora] [ERRO]: $mensagem" . PHP_EOL;
        file_put_contents($arquivoLog, $logFormatado, FILE_APPEND);
    }
}