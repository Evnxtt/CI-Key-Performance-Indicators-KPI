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
                <h1>Capaian TW 4</h1>
                <div class="export__file">
                    <a href="/CreateTw4"><label class="export__plus-btn" title="Tambah Data"></label></a>
                </div>
            </section>
            <section class="table__body">
                <table>
                    <thead>
                        <tr>
                            <th class="text-table-th"> # </th>
                            <th class="text-table-th"> Id IKK </th>
                            <th class="text-table-th"> Nama IKU </th>
                            <th class="text-table-th"> Nama IKK </th>
                            <th class="text-table-th"> Nama Sasaran Kegiatan </th>
                            <th class="text-table-th"> Progress Kegiatan TW4 </th>
                            <th class="text-table-th"> Kendala Permasalahan TW4 </th>
                            <th class="text-table-th"> Strategi Tidak Lanjut TW4 </th>
                            <th class="text-table-th"> Link Bukti Dukung TW4 </th>
                            <th class="text-table-th" colspan="2"> Action </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($dataiku as $iku) : ?>
                            <tr class="text-table-td">
                                <td>
                                    <a href="/CreateTw4" class="status delivered realisasi-btn"><span style="color: #20c6f8;">s</span>Realisasi<span style="color: #20c6f8;">s</span></a>
                                </td>
                                <td><?= $iku['id_ikk'] ?></td>
                                <td><?= $iku['nama_iku'] ?></td>
                                <td><?= $iku['nama_ikk'] ?></td>
                                <td><?= $iku['nama_sasaran_kegiatan'] ?></td>
                                <td><?= $iku['progres_kegiatan_tw4'] ?></td>
                                <td><?= $iku['kendala_permasalahan_tw4'] ?></td>
                                <td><?= $iku['strategi_tidak_lanjut_tw4'] ?></td>
                                <td><?= $iku['link_bukti_dukung_tw4'] ?></td>
                                <td>
                                    <a href="/EditCapaian4/<?= $iku['id_capaian4']; ?>" class="edit-btn status pending">
                                        <span style="color: #ebc474;">s</span>Edit<span style="color: #ebc474;">s</span>
                                    </a>
                                </td>
                                <td>
                                    <a href="/DeleteCapaian4/<?= $iku['id_capaian4']; ?>" class="delete-btn status cancelled" onclick="return confirm('Apakah Anda Yakin ?')">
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