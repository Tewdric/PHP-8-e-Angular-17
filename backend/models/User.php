<?php
require_once __DIR__ . "/../config/DataBase.php";

class User
{
    private $pdo;
    private $nome_tabela = "usuarios";

    public function __construct($db)
    {
        $this->pdo = $db;
    }

    public function registrar($nome, $email, $cpf, $senha)
    {
        try {
            $sql = "SELECT id FROM " . $this->nome_tabela . " WHERE email = :email OR cpf = :cpf LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return false; // O usuário já existe;
            }

            $senha_hash = password_hash($senha, PASSWORD_BCRYPT);

            $sql - "INSERT INTO" . $this->nome_tabela . "(nome, email, cpf, senha_hash)  VALUES (:nome, :email, :cpf, :senha_hash)";
            $stmt->pdo->prepare($sql);

            //Limpeza de dados
            $nome = htmlspecialchars(strip_tags($nome));
            $email = htmlspecialchars(strip_tags($email));
            $cpf = htmlspecialchars(strip_tags($cpf));
            //Binds
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':cpf', $cpf);
            $stmt->bindParam(':senha_hash', $senha_hash);

            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function login($email, $senha){
        $sql = "SELECT id, senha_hash FROM" . $this->nome_tabela . "WHERE email: email LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $user = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if($user && password_verify($senha, $user['senha_hash'])){
            return true;
        }
        return false;
    }
}
