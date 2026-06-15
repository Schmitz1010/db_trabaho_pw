<?php
class DB {
    // Guarda a conexão ativa para ser reutilizada (Padrão Singleton)
    private static $conexao;
    // Guarda o nome da tabela que será usada nos métodos genéricos
    private $table_name;

    // CONSTRUTOR: Permite instanciar a classe passando uma tabela. Ex: $db = new DB('espaco');
    public function __construct($table_name = null) {
        $this->table_name = $table_name;
    }

    // MÉTODO SINGLETON: Garante uma única conexão com o banco de dados em todo o sistema
    public static function getConexao() {
        if (!isset(self::$conexao)) {
            try {
                $host = '127.0.0.1';
                $port = '3306'; 
                $dbname = 'db_trabalho_pw';
                $username = 'root';
                $password = '';

                self::$conexao = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
                self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erro de conexão com o banco de dados: " . $e->getMessage());
            }
        }
        return self::$conexao;
    }

    // Retorna a conexão ativa de forma interna e limpa para os métodos abaixo
    private function conn() {
        return self::getConexao();
    }


    // Retorna todos os registros da tabela atual
    public function all() {
        $sql = "SELECT * FROM $this->table_name";
        $st = $this->conn()->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC); // Retorna em Array para não quebrar seus códigos atuais
    }

    // Busca um único registro pelo ID
    public function find($id) {
        $sql = "SELECT * FROM $this->table_name WHERE id = ?";
        $st = $this->conn()->prepare($sql);
        $st->execute([$id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    // Busca um registro por um campo e valor específicos
    public function findBy($campo, $valor) {
        $sql = "SELECT * FROM $this->table_name WHERE $campo = ?";
        $st = $this->conn()->prepare($sql);
        $st->execute([$valor]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    // Insere dados dinamicamente recebendo um array associativo
    public function store($dados) {
        $campos = "";
        $marcadores = "";
        $vetorData = [];
        $sep = "";

        foreach ($dados as $campo => $valor) {
            $campos .= $sep . $campo;
            $marcadores .= $sep . "?";
            $vetorData[] = $valor;
            $sep = ",";
        }
        $sql = "INSERT INTO $this->table_name ($campos) VALUES ($marcadores);";

        try {
            $st = $this->conn()->prepare($sql);
            return $st->execute($vetorData);
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir: " . $e->getMessage());
        }
    }

    // Atualiza dados dinamicamente com base no ID enviado no array
    public function update($dados) {
        $campos = "";
        $vetorData = [];
        $sep = "";

        foreach ($dados as $campo => $valor) {
            if ($campo !== 'id') {
                $campos .= $sep . " $campo = ?";
                $vetorData[] = $valor;
                $sep = ", ";
            }
        }
        $vetorData[] = $dados['id'];
        $sql = "UPDATE $this->table_name SET $campos WHERE id = ?;";

        try {
            $st = $this->conn()->prepare($sql);
            return $st->execute($vetorData);
        } catch (PDOException $e) {
            throw new Exception("Erro ao atualizar: " . $e->getMessage());
        }
    }

    // Deleta um registro pelo ID
    public function destroy($id) {
        try {
            $sql = "DELETE FROM $this->table_name WHERE id = ?;";
            $st = $this->conn()->prepare($sql);
            return $st->execute([$id]);
        } catch (PDOException $e) {
            throw new Exception("Erro ao deletar: " . $e->getMessage());
        }
    }

    // Pesquisa registros usando o operador LIKE (Barra de pesquisas)
    public function search($dados) {
        $campo = $dados['tipo'];
        $valor = $dados['valor'];

        $sql = "SELECT * FROM $this->table_name WHERE $campo LIKE ? ";

        try {
            $st = $this->conn()->prepare($sql);
            $st->execute(["%$valor%"]);
            return $st->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Erro ao pesquisar: " . $e->getMessage()); // Corrigido o texto do erro aqui!
        }
    }

    // -----------------------------------------------------------------
    // MÉTODO BÔNUS: Para consultas complexas manuais (Ex: INNER JOINs)
    // -----------------------------------------------------------------
    public function queryCustomizada($sql, $params = []) {
        try {
            $st = $this->conn()->prepare($sql);
            $st->execute($params);
            return $st->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Erro na consulta customizada: " . $e->getMessage());
        }
    }
}
?>