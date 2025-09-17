<h2><?= isset($course) ? 'Edit Course' : 'Tambah Course' ?></h2>

<form method="post" action="<?= $action ?>">
    <?php if(isset($course)): ?>
        <p><b>ID Course:</b> <?= $course['course_id'] ?></p>
    <?php endif; ?>

    <label>Nama Course:</label><br>
    <input type="text" name="course_name" value="<?= isset($course) ? $course['course_name'] : old('course_name') ?>"><br><br>

    <label>Deskripsi:</label><br>
    <textarea name="description"><?= isset($course) ? $course['description'] : old('description') ?></textarea><br><br>
    
    <label>Credits:</label><br>
    <input type="text" name="credits" value="<?= isset($course) ? $course['credits'] : old('credits') ?>"><br><br>

    <button type="submit">Simpan</button>
</form>

<a href="<?= site_url('courses') ?>">Kembali</a>