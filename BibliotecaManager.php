<?php
require_once 'Config.php';

class BibliotecaManager {
    private $db;

    public function __construct() {
        $this->db = Config::getConnection();
    }
    public function registrarEmprestimo($usuarioId, $livroId, $diasDevolucao = 14) {
        try {
            $this->db->beginTransaction();

            $sqlLivro = "SELECT quantidade_disponivel FROM livros WHERE id = ? FOR UPDATE";
            $stmtLivro = $this->db->prepare($sqlLivro);
            $stmtLivro->execute([$usuarioId]); 
            $stmtLivro->execute([$livroId]);
            $livro = $stmtLivro->fetch();

            if (!$livro) {
                throw new Exception("Livro com ID $livroId não encontrado no catálogo.");
            }

            if ($livro['quantidade_disponivel'] <= 0) {
                throw new Exception("Operação cancelada: O livro selecionado não possui cópias disponíveis.");
            }

            $dataEmprestimo = date('Y-m-d');
            $dataDevolucaoPrevista = date('Y-m-d', strtotime("+$diasDevolucao days"));

            $sqlEmprestimo = "INSERT INTO emprestimos (usuario_id, data_emprestimo, data_devolucao_prevista, status) VALUES (?, ?, ?, 'ativo')";
            $stmtEmprestimo = $this->db->prepare($sqlEmprestimo);
            $stmtEmprestimo->execute([$usuarioId, $dataEmprestimo, $dataDevolucaoPrevista]);
            
            $emprestimoId = $this->db->lastInsertId();

            $sqlDetalhes = "INSERT INTO detalhes_emprestimo (emprestimo_id, livro_id) VALUES (?, ?)";
            $stmtDetalhes = $this->db->prepare($sqlDetalhes);
            $stmtDetalhes->execute([$emprestimoId, $livroId]);

            $sqlAtualizaEstoque = "UPDATE livros SET quantidade_disponivel = quantidade_disponivel - 1 WHERE id = ?";
            $stmtAtualizaEstoque = $this->db->prepare($sqlAtualizaEstoque);
            $stmtAtualizaEstoque->execute([$livroId]);

            $this->db->commit();
            return [
                "sucesso" => true,
                "mensagem" => "Empréstimo ID $emprestimoId realizado com sucesso! Devolução prevista para: $dataDevolucaoPrevista."
            ];

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Config::registrarLog("Falha na transação de empréstimo: " . $e->getMessage());
            
            return [
                "sucesso" => false,
                "mensagem" => "Não foi possível concluir o empréstimo. Motivo: " . $e->getMessage()
            ];
        }
    }

    public function buscarLivrosPorTitulo($titulo) {
        try {
            $sql = "SELECT * FROM livros WHERE titulo LIKE ? ORDER BY titulo ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(["%$titulo%"]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            Config::registrarLog("Erro ao buscar livros: " . $e->getMessage());
            return [];
        }
    }
}