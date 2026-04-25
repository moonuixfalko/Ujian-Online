<?php

// Autoloader untuk OOP
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/';
    
    // Ganti namespace separator dengan directory separator
    $classPath = str_replace('\\', '/', $class) . '.php';
    
    $file = $baseDir . $classPath;
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Inisialisasi session
use Core\Session;
Session::init();

// Routing sederhana
$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';

// Import classes yang dibutuhkan
use Controllers\AuthController;
use Controllers\DashboardController;
use Controllers\ExamController;
use Core\Auth;

// Handle routing
switch ($page) {
    case 'login':
        $controller = new AuthController();
        if ($action === 'process') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;
        
    case 'register':
        $controller = new AuthController();
        if ($action === 'process') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;
        
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;
        
    case 'exams':
        $controller = new ExamController();
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'edit':
                $controller->edit();
                break;
            case 'update':
                $controller->update();
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'questions':
                // Load questions view for an exam
                $examId = (int)($_GET['exam_id'] ?? 0);
                $examModel = new Models\Exam();
                $questionModel = new Models\Question();
                $exam = $examModel->findById($examId);
                $questions = $questionModel->getByExamId($examId);
                require __DIR__ . '/views/questions/add.php';
                break;
            case 'add-question':
                $controller->addQuestion();
                break;
            case 'save-question':
                $controller->saveQuestion();
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'available-exams':
        $controller = new ExamController();
        $controller->availableExams();
        break;
        
    case 'take-exam':
        $controller = new ExamController();
        $controller->takeExam();
        break;
        
    case 'submit-exam':
        $controller = new ExamController();
        $controller->submitExam();
        break;
        
    case 'my-results':
        $controller = new ExamController();
        $controller->myResults();
        break;
        
    default:
        if (Auth::check()) {
            header('Location: index.php?page=dashboard');
        } else {
            header('Location: index.php?page=login');
        }
}
