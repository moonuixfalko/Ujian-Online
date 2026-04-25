<?php

namespace Models;

use Core\Database;
use PDO;

class Exam
{
    private PDO $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT e.*, u.username as created_by 
            FROM exams e 
            LEFT JOIN users u ON e.created_by = u.id 
            ORDER BY e.created_at DESC
        ");
        return $stmt->fetchAll();
    }
    
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM exams WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO exams (title, description, duration_minutes, start_time, end_time, created_by, status) 
            VALUES (:title, :description, :duration_minutes, :start_time, :end_time, :created_by, :status)
        ");
        
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'created_by' => $data['created_by'],
            'status' => $data['status'] ?? 'draft'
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
        
        $sql = "UPDATE exams SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM exams WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    public function getAvailableExams(int $studentId): array
    {
        $stmt = $this->db->prepare("
            SELECT e.* FROM exams e
            WHERE e.status = 'published'
            AND e.start_time <= NOW()
            AND e.end_time >= NOW()
            AND e.id NOT IN (
                SELECT exam_id FROM exam_attempts WHERE student_id = :student_id
            )
            ORDER BY e.created_at DESC
        ");
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }
}
