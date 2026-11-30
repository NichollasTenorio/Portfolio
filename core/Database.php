<?php

class Database
{
    public array $config = [
        'user'    => 'root',
        'host'    => 'localhost',
        'dbname'  => 'portfolio',
        'charset' => 'utf8mb4',
        'pass'    => ''
    ];

    public string $dsn;

    public function __construct()
    {
        $this->dsn = "
        mysql:host={$this->config['host']};
        dbname={$this->config['dbname']};
        charset={$this->config['charset']}";
    }
}
?>