<?php

namespace Lyrathor\DesafioTurim\DAO;

use PDO;

class PessoaDAO {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function insert(string $nome): int {
        $sql = "INSERT INTO pessoa (nome) VALUES (:nome)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nome' => $nome]);
        
        return (int) $this->pdo->lastInsertId();
    }

    public function insertChild(int $idPessoa, string $nomeFilho): bool {
        $sql = "INSERT INTO filho (id_pessoa, nome) VALUES (:id_p, :nome_f)";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            ':id_p' => $idPessoa,
            ':nome_f' => $nomeFilho
        ]);
    }

    public function all(): array {
        $sql = "SELECT p.id, p.nome AS pai, f.nome AS filho 
                FROM pessoa p 
                LEFT JOIN filho f ON p.id = f.id_pessoa 
                ORDER BY p.nome";
        
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}