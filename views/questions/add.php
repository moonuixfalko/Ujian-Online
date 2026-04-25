<?php
$pageTitle = 'Kelola Soal';
$user = \Core\Auth::user();
ob_start();
?>

<div class="questions-list">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Kelola Soal - <?= htmlspecialchars($exam['title']) ?></h1>
        <a href="index.php?page=exams&action=add-question&exam_id=<?= $exam['id'] ?>" class="btn btn-primary">Tambah Soal</a>
    </div>
    
    <?php if (empty($questions)): ?>
        <p class="text-center">Belum ada soal. Silakan tambahkan soal pertama Anda.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban Benar</th>
                    <th>Poin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($questions as $index => $question): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars(substr($question['question_text'], 0, 100)) ?><?= strlen($question['question_text']) > 100 ? '...' : '' ?></td>
                        <td><strong><?= $question['correct_answer'] ?></strong></td>
                        <td><?= $question['points'] ?></td>
                        <td>
                            <a href="index.php?page=questions&action=edit&id=<?= $question['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="index.php?page=questions&action=delete&id=<?= $question['id'] ?>&exam_id=<?= $exam['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="index.php?page=exams" class="btn btn-secondary">Kembali ke Daftar Ujian</a>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
?>
