<?php

namespace Controllers;

use Core\Auth;
use Models\Exam;
use Models\ExamAttempt;

class DashboardController
{
    private Exam $examModel;
    private ExamAttempt $attemptModel;
    
    public function __construct()
    {
        $this->examModel = new Exam();
        $this->attemptModel = new ExamAttempt();
    }
    
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        
        if ($user['role'] === 'admin') {
            $totalExams = count($this->examModel->getAll());
            $stats = [
                'total_exams' => $totalExams,
                'published_exams' => 0,
                'draft_exams' => 0
            ];
            
            $exams = $this->examModel->getAll();
            foreach ($exams as $exam) {
                if ($exam['status'] === 'published') {
                    $stats['published_exams']++;
                } else {
                    $stats['draft_exams']++;
                }
            }
            
            require __DIR__ . '/../views/dashboard/admin.php';
        } else {
            $attempts = $this->attemptModel->getStudentAttempts($user['id']);
            $completedExams = array_filter($attempts, fn($a) => $a['status'] === 'completed');
            
            $stats = [
                'total_taken' => count($attempts),
                'completed' => count($completedExams),
                'average_score' => 0
            ];
            
            if (count($completedExams) > 0) {
                $totalScore = array_sum(array_column($completedExams, 'score'));
                $stats['average_score'] = round($totalScore / count($completedExams), 2);
            }
            
            require __DIR__ . '/../views/dashboard/student.php';
        }
    }
}
