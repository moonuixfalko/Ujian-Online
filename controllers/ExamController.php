<?php

namespace Controllers;

use Core\Auth;
use Core\Session;
use Models\Exam;
use Models\Question;
use Models\ExamAttempt;

class ExamController
{
    private Exam $examModel;
    private Question $questionModel;
    private ExamAttempt $attemptModel;
    
    public function __construct()
    {
        $this->examModel = new Exam();
        $this->questionModel = new Question();
        $this->attemptModel = new ExamAttempt();
    }
    
    public function index(): void
    {
        Auth::requireAdmin();
        $exams = $this->examModel->getAll();
        require __DIR__ . '/../views/exams/index.php';
    }
    
    public function create(): void
    {
        Auth::requireAdmin();
        require __DIR__ . '/../views/exams/create.php';
    }
    
    public function store(): void
    {
        Auth::requireAdmin();
        
        $user = Auth::user();
        $examId = $this->examModel->create([
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'duration_minutes' => (int)($_POST['duration_minutes'] ?? 60),
            'start_time' => $_POST['start_time'] ?? date('Y-m-d H:i:s'),
            'end_time' => $_POST['end_time'] ?? date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_by' => $user['id'],
            'status' => $_POST['status'] ?? 'draft'
        ]);
        
        if ($examId) {
            Session::set('success', 'Ujian berhasil dibuat');
            header('Location: index.php?page=exams&action=questions&exam_id=' . $examId);
        } else {
            Session::set('error', 'Gagal membuat ujian');
            header('Location: index.php?page=exams&action=create');
        }
        exit;
    }
    
    public function edit(): void
    {
        Auth::requireAdmin();
        $examId = (int)($_GET['exam_id'] ?? 0);
        $exam = $this->examModel->findById($examId);
        
        if (!$exam) {
            Session::set('error', 'Ujian tidak ditemukan');
            header('Location: index.php?page=exams');
            exit;
        }
        
        require __DIR__ . '/../views/exams/edit.php';
    }
    
    public function update(): void
    {
        Auth::requireAdmin();
        
        $examId = (int)($_POST['exam_id'] ?? 0);
        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'duration_minutes' => (int)($_POST['duration_minutes'] ?? 60),
            'start_time' => $_POST['start_time'] ?? '',
            'end_time' => $_POST['end_time'] ?? '',
            'status' => $_POST['status'] ?? 'draft'
        ];
        
        if ($this->examModel->update($examId, $data)) {
            Session::set('success', 'Ujian berhasil diupdate');
        } else {
            Session::set('error', 'Gagal mengupdate ujian');
        }
        
        header('Location: index.php?page=exams');
        exit;
    }
    
    public function delete(): void
    {
        Auth::requireAdmin();
        
        $examId = (int)($_GET['exam_id'] ?? 0);
        
        if ($this->examModel->delete($examId)) {
            Session::set('success', 'Ujian berhasil dihapus');
        } else {
            Session::set('error', 'Gagal menghapus ujian');
        }
        
        header('Location: index.php?page=exams');
        exit;
    }
    
    // Questions management
    public function addQuestion(): void
    {
        Auth::requireAdmin();
        $examId = (int)($_GET['exam_id'] ?? 0);
        $exam = $this->examModel->findById($examId);
        
        if (!$exam) {
            Session::set('error', 'Ujian tidak ditemukan');
            header('Location: index.php?page=exams');
            exit;
        }
        
        $questions = $this->questionModel->getByExamId($examId);
        require __DIR__ . '/../views/questions/add.php';
    }
    
    public function saveQuestion(): void
    {
        Auth::requireAdmin();
        
        $examId = (int)($_POST['exam_id'] ?? 0);
        $questionId = $this->questionModel->create([
            'exam_id' => $examId,
            'question_text' => $_POST['question_text'] ?? '',
            'option_a' => $_POST['option_a'] ?? '',
            'option_b' => $_POST['option_b'] ?? '',
            'option_c' => $_POST['option_c'] ?? '',
            'option_d' => $_POST['option_d'] ?? '',
            'correct_answer' => $_POST['correct_answer'] ?? 'A',
            'points' => (int)($_POST['points'] ?? 1)
        ]);
        
        if ($questionId) {
            Session::set('success', 'Soal berhasil ditambahkan');
        } else {
            Session::set('error', 'Gagal menambahkan soal');
        }
        
        header('Location: index.php?page=exams&action=questions&exam_id=' . $examId);
        exit;
    }
    
    // Student exam taking
    public function availableExams(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        
        if ($user['role'] !== 'student') {
            header('Location: index.php?page=dashboard');
            exit;
        }
        
        $exams = $this->examModel->getAvailableExams($user['id']);
        require __DIR__ . '/../views/student/available-exams.php';
    }
    
    public function takeExam(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $examId = (int)($_GET['exam_id'] ?? 0);
        
        $exam = $this->examModel->findById($examId);
        if (!$exam) {
            Session::set('error', 'Ujian tidak ditemukan');
            header('Location: index.php?page=available-exams');
            exit;
        }
        
        // Check if already taken
        $existingAttempt = $this->attemptModel->findByStudentAndExam($user['id'], $examId);
        if ($existingAttempt && $existingAttempt['status'] === 'completed') {
            Session::set('error', 'Anda sudah mengikuti ujian ini');
            header('Location: index.php?page=available-exams');
            exit;
        }
        
        // Create or get attempt
        if (!$existingAttempt) {
            $attemptId = $this->attemptModel->create($examId, $user['id']);
            $attempt = $this->attemptModel->findById($attemptId);
        } else {
            $attempt = $existingAttempt;
        }
        
        $questions = $this->questionModel->getByExamId($examId);
        require __DIR__ . '/../views/student/take-exam.php';
    }
    
    public function submitExam(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        
        $attemptId = (int)($_POST['attempt_id'] ?? 0);
        $answers = $_POST['answers'] ?? [];
        
        $attempt = $this->attemptModel->findById($attemptId);
        if (!$attempt || $attempt['student_id'] !== $user['id']) {
            Session::set('error', 'Data ujian tidak valid');
            header('Location: index.php?page=available-exams');
            exit;
        }
        
        // Calculate score
        $questions = $this->questionModel->getByExamId($attempt['exam_id']);
        $score = 0;
        
        foreach ($questions as $question) {
            if (isset($answers[$question['id']]) && $answers[$question['id']] === $question['correct_answer']) {
                $score += $question['points'];
            }
        }
        
        if ($this->attemptModel->submit($attemptId, $answers, $score)) {
            Session::set('success', 'Jawaban berhasil disubmit. Skor Anda: ' . $score);
            header('Location: index.php?page=my-results');
        } else {
            Session::set('error', 'Gagal menyimpan jawaban');
            header('Location: index.php?page=take-exam&exam_id=' . $attempt['exam_id']);
        }
        exit;
    }
    
    public function myResults(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        
        $attempts = $this->attemptModel->getStudentAttempts($user['id']);
        require __DIR__ . '/../views/student/my-results.php';
    }
}
