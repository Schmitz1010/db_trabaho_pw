<?php
require_once __DIR__ . '/../admin/db.class.php';

class Usuario {
    private $conn;

    public function __construct() {
        $this->conn = DB::getConexao();
    }

    public function inserir($nome, $telefone, $email, $login, $senha) {
        try {
            $sql = "INSERT INTO usuario (nome, telefone, email, login, senha) 
                    VALUES (:nome, :telefone, :email, :login, :senha)";
            $stmt = $this->conn->prepare($sql);
            
            return $stmt->execute([
                ':nome' => $nome,
                ':telefone' => $telefone,
                ':email' => $email,
                ':login' => $login,
                ':senha' => $senha
            ]);
        } catch (PDOException $e) {
            die("Erro ao inserir usuário: " . $e->getMessage());
        }
    }

    public function listar($busca = "") {
        try {
            if (!empty($busca)) {
                $sql = "SELECT * FROM usuario WHERE nome LIKE :busca OR email LIKE :busca ORDER BY id DESC";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([':busca' => "%" . $busca . "%"]);
            } else {
                $sql = "SELECT * FROM usuario ORDER BY id DESC";
                $stmt = $this->conn->query($sql);
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erro ao listar usuários: " . $e->getMessage());
        }
    }

    public function excluir($id) {
        try {
            $sql = "DELETE FROM usuario WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            die("Erro ao excluir usuário: " . $e->getMessage());
        }
    }

    public function login($login, $senha) {
        try {
            $sql = "SELECT * FROM usuario WHERE login = :login AND senha = :senha";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':login' => $login,
                ':senha' => $senha
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erro ao realizar login: " . $e->getMessage());
        }
    }

    public function logar($login, $senha) {
        return $this->login($login, $senha);
    }
}
?>