<?php
$pageTitle = 'Ujian Tersedia';
$user = \Core\Auth::user();
ob_start();
?>

<div class="available-exams">
    <h1>Ujian Tersedia</h1>
    
    <?php if (empty($exams)): ?>
        <p class="text-center mt-4">Tidak ada ujian tersedia saat ini.</p>
    <?php else: ?>
        <div class="exam-grid mt-4">
            <?php foreach ($exams as $exam): ?>
                <div class="exam-card">
                    <h3><?= htmlspecialchars($exam['title']) ?></h3>
                    <?php if ($exam['description']): ?>
                        <p><?= htmlspecialchars(substr($exam['description'], 0, 150)) ?><?= strlen($exam['description']) > 150 ? '...' : '' ?></p>
                    <?php endif; ?>
                    <ul class="exam-info">
                        <li><strong>Durasi:</strong> <?= $exam['duration_minutes'] ?> menit</li>
                        <li><strong>Mulai:</strong> <?= date('d/m/Y H:i', strtotime($exam['start_time'])) ?></li>
                        <li><strong>Selesai:</strong> <?= date('d/m/Y H:i', strtotime($exam['end_time'])) ?></li>
                    </ul>
                    <a href="index.php?page=take-exam&exam_id=<?= $exam['id'] ?>" class="btn btn-primary btn-block">Mulai Ujian</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
?>
