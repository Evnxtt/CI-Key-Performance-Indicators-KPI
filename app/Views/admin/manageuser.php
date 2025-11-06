<?= $this->extend('layout/template-admin') ?>

<?= $this->section('content') ?>
<section class="home">
    <div class="text">
        <main class="table" id="customers_table">
            <?php if (session()->getFlashdata('Message')) { ?>
                <div class="alert alert-danger">
                    <script>
                        alert('<?= session()->getFlashdata('Message') ?> ')
                    </script>
                </div>
            <?php } ?>
            <main class="table" id="customers_table">
                <section class="table__header">
                    <h1>Manage User</h1>
                    <div class="export__file">
                        <a href="/CreateUser"><label class="export__plus-btn" title="Tambah Data"></label></a>
                    </div>
                </section>
                <section class="table__body">
                    <table>
                        <thead>
                            <tr>
                                <th class="text-table-th"> # </th>
                                <th class="text-table-th"> Username </th>
                                <th class="text-table-th"> Password </th>
                                <th class="text-table-th"> Level </th>
                                <th class="text-table-th"> Pengguna </th>
                                <th class="text-table-th"> T.A </th>
                                <th class="text-table-th" colspan="2"> Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($datauser as $user) : ?>
                                <tr class="text-table-td">
                                    <td><?= $no++; ?></td>
                                    <td><?= $user['username'] ?></td>
                                    <td><?= $user['password'] ?></td>
                                    <td><?= $user['level'] ?></td>
                                    <td><?= $user['pengguna'] ?></td>
                                    <td><?= $user['tahun'] ?></td>
                                    <td>
                                        <a href="/EditUser/<?= $user['id']; ?>" class="edit-btn status pending">
                                            <span style="color: #ebc474;">s</span>Edit<span style="color: #ebc474;">s</span>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="/DeleteUser/<?= $user['id']; ?>" class="delete-btn status cancelled" onclick="return confirm('Apakah Anda Yakin ?')">
                                            <span style="color: #d893a3;">s</span>Delete<span style="color: #d893a3;">s</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>
            </main>
    </div>
</section>
<?= $this->endsection() ?>