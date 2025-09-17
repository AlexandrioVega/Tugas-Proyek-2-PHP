<h2>Mata Kuliah Saya</h2>
<p>Daftar mata kuliah yang sudah Anda ambil.</p>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Code MK</th>
            <th>Nama Course</th>
            <th>Deskripsi</th>
            <th>Credits</th>
            <th>Tanggal Ambil</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($my_courses)): ?>
            <tr>
                <td colspan="5">Belum ada mata kuliah yang diambil.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($my_courses as $course): ?>
                <tr>
                    <td><?= $course['course_id'] ?></td>
                    <td><?= $course['course_name'] ?></td>
                    <td><?= $course['description'] ?></td>
                    <td><?= $course['credits'] ?></td>
                    <td><?= $course['enroll_date'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<a href="<?= site_url('courses') ?>">Kembali ke daftar semua kursus</a>