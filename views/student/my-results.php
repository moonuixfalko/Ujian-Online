<?php
$pageTitle = 'Hasil Ujian Saya';
$user = \Core\Auth::user();
ob_start();
?>

<div class="my-results">
    <h1>Hasil Ujian Saya</h1>
    
    <?php if (empty($attempts)): ?>
        <p class="text-center mt-4">Anda belum mengikuti ujian apapun.</p>
    <?php else: ?>
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Ujian</th>
                    <th>Tanggal Dikerjakan</th>
                    <th>Status</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attempts as $index => $attempt): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($attempt['exam_title']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($attempt['started_at'])) ?></td>
                        <td>
                            <span class="badge badge-<?= $attempt['status'] === 'completed' ? 'success' : 'warning' ?>">
                                <?= ucfirst(str_replace('_', ' ', $attempt['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($attempt['status'] === 'completed'): ?>
                                <strong><?= $attempt['score'] ?></strong>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
?>
