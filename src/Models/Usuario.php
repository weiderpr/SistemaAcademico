<?php
namespace Models;

use Database;
use PDO;

class Usuario {
    
    /**
     * Tenta autenticar um usuário pelo email e senha
     * @param string $email
     * @param string $senha
     * @return array|false Retorna os dados do usuário ou false se falhar
     */
    public static function authenticar($email, $senha) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT id, nome, email, senha_hash, papel, instituicao_id FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
            // Remove o hash antes de retornar para a sessão
            unset($usuario['senha_hash']);
            return $usuario;
        }
        
        return false;
    }
    
    /**
     * Busca um usuário específico
     */
    public static function findById($id, $instituicao_id = null) {
        $db = Database::getConnection();
        
        $sql = 'SELECT id, nome, email, papel, instituicao_id FROM usuarios WHERE id = :id';
        if ($instituicao_id) {
            $sql .= ' AND instituicao_id = :inst_id';
        }
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $id);
        if ($instituicao_id) {
            $stmt->bindParam(':inst_id', $instituicao_id);
        }
        $stmt->execute();
        
        $usuario = $stmt->fetch();
        if ($usuario) {
            // Buscar os cursos vinculados a esse usuario
            $usuario['cursos'] = self::getCursosVinculados($id);
        }
        return $usuario;
    }

    /**
     * Busca todos os usuários da instituição
     */
    public static function getAllByInstituicao($instituicao_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT id, nome, email, papel FROM usuarios WHERE instituicao_id = :id ORDER BY nome ASC');
        $stmt->bindParam(':id', $instituicao_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Cria um novo usuário
     */
    public static function create($instituicao_id, $nome, $email, $senha, $papel) {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO usuarios (instituicao_id, nome, email, senha_hash, papel) VALUES (:inst, :nome, :email, :senha, :papel)');
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':inst', $instituicao_id);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha_hash);
        $stmt->bindParam(':papel', $papel);
        
        if ($stmt->execute()) {
            return $db->lastInsertId();
        }
        return false;
    }

    /**
     * Atualiza um usuário (senha opcional)
     */
    public static function update($id, $instituicao_id, $nome, $email, $papel, $senha = null) {
        $db = Database::getConnection();
        
        if ($senha) {
            $stmt = $db->prepare('UPDATE usuarios SET nome = :nome, email = :email, papel = :papel, senha_hash = :senha WHERE id = :id AND instituicao_id = :inst');
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt->bindParam(':senha', $senha_hash);
        } else {
            $stmt = $db->prepare('UPDATE usuarios SET nome = :nome, email = :email, papel = :papel WHERE id = :id AND instituicao_id = :inst');
        }
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':inst', $instituicao_id);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':papel', $papel);
        
        return $stmt->execute();
    }

    /**
     * LÓGICA DE VINCULAÇÃO DE CURSOS
     */
    public static function getCursosVinculados($usuario_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT curso_id FROM curso_usuario WHERE usuario_id = :usuario_id');
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN); // Retorna array de IDs [1, 2, 4]
    }

    public static function syncCursos($usuario_id, $cursos_ids) {
        $db = Database::getConnection();
        try {
            $db->beginTransaction();
            
            // 1. Remove todos os vínculos atuais
            $stmtDel = $db->prepare('DELETE FROM curso_usuario WHERE usuario_id = :uid');
            $stmtDel->bindParam(':uid', $usuario_id);
            $stmtDel->execute();
            
            // 2. Insere os novos, se houver
            if (!empty($cursos_ids) && is_array($cursos_ids)) {
                $stmtIns = $db->prepare('INSERT INTO curso_usuario (curso_id, usuario_id) VALUES (:cid, :uid)');
                foreach ($cursos_ids as $curso_id) {
                    $stmtIns->bindParam(':cid', $curso_id);
                    $stmtIns->bindParam(':uid', $usuario_id);
                    $stmtIns->execute();
                }
            }
            
            $db->commit();
            return true;
        } catch (\Exception $e) {
            $db->rollBack();
            return false;
        }
    }
}
