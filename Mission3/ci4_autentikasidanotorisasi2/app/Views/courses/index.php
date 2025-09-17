<h2>Daftar Courses</h2>

<?php if(session()->getFlashdata('success')): ?>
    <p style="color:green;"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
    <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<?php if(session()->get('role') === 'admin'): ?>
    <a href="<?= site_url('courses/create') ?>">Tambah Course</a><br><br>
<?php endif; ?>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>Code MK</th>
            <th>Nama Course</th>
            <th>Deskripsi</th>
            <th>Credits</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($courses as $c): ?>
            <tr>
                <td><?= $c['course_id'] ?></td> <td><?= $c['course_name'] ?></td>
                <td><?= $c['description'] ?></td>
                <td><?= $c['credits'] ?></td>
                <td>
                    <?php if (session()->get('role') === 'student'): ?>
                        <?php if (in_array($c['course_id'], $studentCourses)): ?>
                            <span>Sudah Diambil</span>
                        <?php else: ?>
                            <a href="<?= site_url('courses/enroll/'.$c['course_id']) ?>">Ambil</a>
                        <?php endif; ?>
                    <?php elseif (session()->get('role') === 'admin'): ?>
                        <a href="<?= site_url('courses/edit/'.$c['course_id']) ?>">Edit</a> |
                        <a href="<?= site_url('courses/delete/'.$c['course_id']) ?>" onclick="return confirm('Hapus data?')">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>