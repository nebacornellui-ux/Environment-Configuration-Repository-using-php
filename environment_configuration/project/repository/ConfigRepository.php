<?php
require_once '../config/Env.php';

class ConfigRepository {

    public function __construct($envFile = '../.env') {
        Env::load($envFile);
    }

    public function getDatabaseConfig() {
        return [
            'host' => Env::get('DB_HOST'),
            'name' => Env::get('DB_NAME'),
            'user' => Env::get('DB_USER'),
            'pass' => Env::get('DB_PASS')
        ];
    }

    public function getAppConfig() {
        return [
            'name' => Env::get('APP_NAME', 'MyApp'),
            'env' => Env::get('APP_ENV', 'production'),
            'debug' => filter_var(Env::get('DEBUG', false), FILTER_VALIDATE_BOOLEAN)
        ];
    }

    public function getApiKey() {
        return Env::get('API_KEY');
    }
}