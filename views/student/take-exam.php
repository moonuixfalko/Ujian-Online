<?php
$pageTitle = 'Kerjakan Ujian';
$user = \Core\Auth::user();
ob_start();
?>

<div class="take-exam">
    <div class="exam-header">
        <h1><?= htmlspecialchars($exam['title']) ?></h1>
        <p><?= htmlspecialchars($exam['description'] ?? '') ?></p>
        <div class="exam-timer" id="timer">
            Waktu tersisa: <span id="time-display"><?= $exam['duration_minutes'] ?>:00</span>
        </div>
    </div>
    
    <form method="POST" action="index.php?page=submit-exam" id="exam-form">
        <input type="hidden" name="attempt_id" value="<?= $attempt['id'] ?>">
        
        <?php foreach ($questions as $index => $question): ?>
            <div class="question-card">
                <h3>Soal <?= $index + 1 ?></h3>
                <p class="question-text"><?= htmlspecialchars($question['question_text']) ?></p>
                
                <div class="options">
                    <label class="option">
                        <input type="radio" name="answers[<?= $question['id'] ?>]" value="A" required>
                        <span>A. <?= htmlspecialchars($question['option_a']) ?></span>
                    </label>
                    
                    <label class="option">
                        <input type="radio" name="answers[<?= $question['id'] ?>]" value="B">
                        <span>B. <?= htmlspecialchars($question['option_b']) ?></span>
                    </label>
                    
                    <label class="option">
                        <input type="radio" name="answers[<?= $question['id'] ?>]" value="C">
                        <span>C. <?= htmlspecialchars($question['option_c']) ?></span>
                    </label>
                    
                    <label class="option">
                        <input type="radio" name="answers[<?= $question['id'] ?>]" value="D">
                        <span>D. <?= htmlspecialchars($question['option_d']) ?></span>
                    </label>
                </div>
            </div>
        <?php endforeach; ?>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg" onclick="return confirm('Yakin ingin mengumpulkan jawaban?')">Submit Jawaban</button>
        </div>
    </form>
</div>

<script>
// Simple countdown timer
(function() {
    let duration = <?= (int)$exam['duration_minutes'] * 60 ?>;
    const display = document.getElementById('time-display');
    
    const timer = setInterval(function() {
        let minutes = Math.floor(duration / 60);
        let seconds = duration % 60;
        
        seconds = seconds < 10 ? '0' + seconds : seconds;
        display.textContent = minutes + ':' + seconds;
        
        if (--duration < 0) {
            clearInterval(timer);
            alert('Waktu ujian telah habis!');
            document.getElementById('exam-form').submit();
        }
    }, 1000);
})();
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
?>
