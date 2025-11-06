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
                <h1>Form IKK</h1>
                <div class="export__file">
                    <a href="/CreateIKK"><label class="export__plus-btn" title="Tambah Data"></label></a>
                </div>
            </section>
            <section class="table__body">
                <table>
                    <thead>
                        <tr>
                            <th class="text-table-th"> # </th>
                            <th class="text-table-th"> Id IKK </th>
                            <th class="text-table-th"> Nama Sasaran Kegiatan </th>
                            <th class="text-table-th"> Nama IKU </th>
                            <th class="text-table-th"> Nama IKK </th>
                            <th class="text-table-th"> Satuan </th>
                            <th class="text-table-th"> Target Tahun </th>
                            <th class="text-table-th"> Target TW1 </th>
                            <th class="text-table-th"> Target TW2 </th>
                            <th class="text-table-th"> Target TW3 </th>
                            <th class="text-table-th"> Target TW4 </th>
                            <th class="text-table-th" colspan="2"> Action </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($datauser as $iku) : ?>
                            <tr class="text-table-td">
                                <td><?= $no++; ?></td>
                                <td><?= $iku['id_ikk'] ?></td>
                                <td><?= $iku['nama_sasaran_kegiatan'] ?></td>
                                <td><?= $iku['nama_iku'] ?></td>
                                <td><?= $iku['nama_ikk'] ?></td>
                                <td><?= $iku['satuan'] ?></td>
                                <td><?= $iku['target_tahun'] ?></td>
                                <td><?= $iku['target_tw1'] ?></td>
                                <td><?= $iku['target_tw2'] ?></td>
                                <td><?= $iku['target_tw3'] ?></td>
                                <td><?= $iku['target_tw4'] ?></td>
                                <td>
                                    <a href="/EditIKK/<?= $iku['id_ikk']; ?>" class="edit-btn status pending">
                                        <span style="color: #ebc474;">s</span>Edit<span style="color: #ebc474;">s</span>
                                    </a>
                                </td>
                                <td>
                                    <a href="/DeleteIKK/<?= $iku['id_ikk']; ?>" class="delete-btn status cancelled" onclick="return confirm('Apakah Anda Yakin ?')">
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