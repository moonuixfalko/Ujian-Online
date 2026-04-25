<?php

namespace Models;

use Core\Database;
use PDO;

class Question
{
    private PDO $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getByExamId(int $examId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM questions WHERE exam_id = :exam_id ORDER BY id ASC");
        $stmt->execute(['exam_id' => $examId]);
        return $stmt->fetchAll();
    }
    
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM questions WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer, points) 
            VALUES (:exam_id, :question_text, :option_a, :option_b, :option_c, :option_d, :correct_answer, :points)
        ");
        
        $stmt->execute([
            'exam_id' => $data['exam_id'],
            'question_text' => $data['question_text'],
            'option_a' => $data['option_a'],
            'option_b' => $data['option_b'],
            'option_c' => $data['option_c'],
            'option_d' => $data['option_d'],
            'correct_answer' => $data['correct_answer'],
            'points' => $data['points'] ?? 1
        ]);
        
        return (int) $this->db->lastInsertId();
    }
    
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = ['id' => $id];
        
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[$key] = $value;
        }
        
        $sql = "UPDATE questions SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM questions WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    public function deleteByExamId(int $examId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM questions WHERE exam_id = :exam_id");
        return $stmt->execute(['exam_id' => $examId]);
    }
}
