<?= $this->extend('layout/template') ?>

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
                <h1>Data IKU</h1>
                <div class="export__file">
                    <a href="/CreateDataIKU"><label class="export__plus-btn" title="Tambah Data"></label></a>
                </div>
            </section>
            <section class="table__body">
                <table>
                    <thead>
                        <tr>
                            <th class="text-table-th"> # </th>
                            <th class="text-table-th"> Data Capaian </th>
                            <th class="text-table-th"> Progress Kegiatan </th>
                            <th class="text-table-th"> Kendala Permasalahan </th>
                            <th class="text-table-th"> Strategi Tidak Lanjut </th>
                            <th class="text-table-th"> Nama IKU </th>
                            <th class="text-table-th"> Nama IKK </th>
                            <th class="text-table-th" colspan="2"> Action </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($dataiku as $iku) : ?>
                            <tr class="text-table-td">
                                <td>
                                    <a href="/CreateDataIKU" class="status delivered realisasi-btn"><span style="color: #20c6f8;">s</span>Realisasi<span style="color: #20c6f8;">s</span></a>
                                </td>
                                <td><?= $iku['data_capaian'] ?></td>
                                <td><?= $iku['progres_kegiatan'] ?></td>
                                <td><?= $iku['kendala_permasalahan'] ?></td>
                                <td><?= $iku['strategi_tidak_lanjut'] ?></td>
                                <td><?= $iku['nama_iku'] ?></td>
                                <td><?= $iku['nama_ikk'] ?></td>
                                <td>
                                    <a href="/EditCapaianIKU/<?= $iku['id_capaian_iku']; ?>" class="edit-btn status pending">
                                        <span style="color: #ebc474;">s</span>Edit<span style="color: #ebc474;">s</span>
                                    </a>
                                </td>
                                <td>
                                    <a href="/DeleteCapaianIKU/<?= $iku['id_capaian_iku']; ?>" class="delete-btn status cancelled" onclick="return confirm('Apakah Anda Yakin ?')">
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