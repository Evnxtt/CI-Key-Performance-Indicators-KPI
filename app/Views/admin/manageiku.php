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
            <section class="table__header">
                <h1>Manage IKK</h1>
                <div class="export__file">
                    <a href="/CreateManageIKU"><label class="export__plus-btn" title="Tambah Data"></label></a>
                </div>
            </section>
            <section class="table__body">
                <table>
                    <thead>
                        <tr>
                            <th class="text-table-th"> # </th>
                            <th class="text-table-th"> Nama User </th>
                            <th class="text-table-th"> Nama IKU </th>
                            <th class="text-table-th"> Sasaran Kegiatan </th>
                            <th class="text-table-th"> Nama IKK </th>
                            <th class="text-table-th"> T.A </th>
                            <th class="text-table-th" colspan="2"> Action </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($dataiku as $iku) : ?>
                            <tr class="text-table-td">
                                <td><?= $no++; ?></td>
                                <td><?= $iku['nama_user'] ?></td>
                                <td><?= $iku['nama_iku'] ?></td>
                                <td><?= $iku['sasaran_kegiatan'] ?></td>
                                <td><?= $iku['nama_ikk'] ?></td>
                                <td><?= $iku['tahun'] ?></td>
                                <td>
                                    <a href="/EditIKU/<?= $iku['id_manage_ikk']; ?>" class="edit-btn status pending">
                                        <span style="color: #ebc474;">s</span>Edit<span style="color: #ebc474;">s</span>
                                    </a>
                                </td>
                                <td>
                                    <a href="/DeleteIKU/<?= $iku['id_manage_ikk']; ?>" class="delete-btn status cancelled" onclick="return confirm('Apakah Anda Yakin ?')">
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