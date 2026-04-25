<?php

namespace Models;

use Core\Database;
use PDO;

class ExamAttempt
{
    private PDO $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create(int $examId, int $studentId): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO exam_attempts (exam_id, student_id, status, started_at) 
            VALUES (:exam_id, :student_id, 'in_progress', NOW())
        ");
        
        $stmt->execute([
            'exam_id' => $examId,
            'student_id' => $studentId
        ]);
        
        return (int) $this->db->lastInsertId();
    }
    
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM exam_attempts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    public function findByStudentAndExam(int $studentId, int $examId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM exam_attempts 
            WHERE student_id = :student_id AND exam_id = :exam_id 
            ORDER BY started_at DESC LIMIT 1
        ");
        $stmt->execute([
            'student_id' => $studentId,
            'exam_id' => $examId
        ]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    public function submit(int $attemptId, array $answers, int $score): bool
    {
        $this->db->beginTransaction();
        
        try {
            // Update attempt status
            $stmt = $this->db->prepare("
                UPDATE exam_attempts 
                SET status = 'completed', score = :score, submitted_at = NOW() 
                WHERE id = :id
            ");
            $stmt->execute(['score' => $score, 'id' => $attemptId]);
            
            // Save answers
            foreach ($answers as $questionId => $answer) {
                $stmt = $this->db->prepare("
                    INSERT INTO attempt_answers (attempt_id, question_id, student_answer) 
                    VALUES (:attempt_id, :question_id, :student_answer)
                ");
                $stmt->execute([
                    'attempt_id' => $attemptId,
                    'question_id' => $questionId,
                    'student_answer' => $answer
                ]);
            }
            
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    public function getStudentAttempts(int $studentId): array
    {
        $stmt = $this->db->prepare("
            SELECT ea.*, e.title as exam_title 
            FROM exam_attempts ea
            JOIN exams e ON ea.exam_id = e.id
            WHERE ea.student_id = :student_id
            ORDER BY ea.started_at DESC
        ");
        $stmt->execute(['student_id' => $studentId]);
        return $stmt->fetchAll();
    }
}
