<?php

class Produto {
    
    private $pdo;

    function __construct() {
        $dsn  = "mysql:dbname=modularProduto;host=localhost"; 
        $user = "root";
        $pass = "";

        try {
            $this->pdo = new PDO($dsn, $user, $pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (Throwable $th) {
            echo "Erro na conexão: " . $th->getMessage();
            return false;
        }
    }

    public function enviarProduto($nome, $descricao, $fotos = array()) {
        try {
            // Inserir produto na tabela produto
            $sql = "INSERT INTO produto (descricao, nome_produto) VALUES (:d, :n)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(":d", $descricao);
            $stmt->bindValue(":n", $nome);
            $stmt->execute();

            $id_produto = $this->pdo->lastInsertId();

            // Inserir imagens na tabela imagens
            if (count($fotos) > 0) {
                foreach ($fotos as $nome_foto) {
                    $sql = "INSERT INTO imagens (nome_imagem, fk_id_produto) VALUES (:n, :fk)";
                    $stmt = $this->pdo->prepare($sql);
                    $stmt->bindValue(":n", $nome_foto);
                    $stmt->bindValue(":fk", $id_produto);
                    $stmt->execute();
                }
            }

            return true;

        } catch (Throwable $th) {
            echo "Erro ao enviar produto: " . $th->getMessage();
            return false;
        }
    }
}
?>
