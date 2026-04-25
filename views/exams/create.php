<?php
$pageTitle = 'Buat Ujian Baru';
$user = \Core\Auth::user();
ob_start();
?>

<div class="exam-form">
    <h1>Buat Ujian Baru</h1>
    
    <form method="POST" action="index.php?page=exams&action=store">
        <div class="form-group">
            <label for="title">Judul Ujian</label>
            <input type="text" id="title" name="title" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="duration_minutes">Durasi (menit)</label>
                <input type="number" id="duration_minutes" name="duration_minutes" class="form-control" value="60" min="1">
            </div>
            
            <div class="form-group col-md-6">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="start_time">Waktu Mulai</label>
                <input type="datetime-local" id="start_time" name="start_time" class="form-control" required>
            </div>
            
            <div class="form-group col-md-6">
                <label for="end_time">Waktu Selesai</label>
                <input type="datetime-local" id="end_time" name="end_time" class="form-control" required>
            </div>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php?page=exams" class="btn btn-secondary ml-2">Batal</a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
?>
