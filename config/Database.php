<?php

class Database
{
    private string $host = "localhost";
    private string $dbname = "cabinet_dentaire";
    private string $username = "root";
    private string $password = "";

    public function getConnection(): PDO
    {
        try {
            $connexion = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $connexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $connexion;

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}