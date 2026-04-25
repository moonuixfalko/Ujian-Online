<?php
$pageTitle = 'Edit Ujian';
$user = \Core\Auth::user();
ob_start();
?>

<div class="exam-form">
    <h1>Edit Ujian</h1>
    
    <form method="POST" action="index.php?page=exams&action=update">
        <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">
        
        <div class="form-group">
            <label for="title">Judul Ujian</label>
            <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($exam['title']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" class="form-control" rows="3"><?= htmlspecialchars($exam['description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="duration_minutes">Durasi (menit)</label>
                <input type="number" id="duration_minutes" name="duration_minutes" class="form-control" value="<?= $exam['duration_minutes'] ?>" min="1">
            </div>
            
            <div class="form-group col-md-6">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="draft" <?= $exam['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $exam['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="start_time">Waktu Mulai</label>
                <input type="datetime-local" id="start_time" name="start_time" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($exam['start_time'])) ?>" required>
            </div>
            
            <div class="form-group col-md-6">
                <label for="end_time">Waktu Selesai</label>
                <input type="datetime-local" id="end_time" name="end_time" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($exam['end_time'])) ?>" required>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php?page=exams" class="btn btn-secondary ml-2">Batal</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
?>
