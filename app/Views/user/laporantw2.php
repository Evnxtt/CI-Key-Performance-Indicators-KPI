<?php

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan-tw2.xls");
?>
<table border=1>
    <thead>
        <tr>
            <th class="text-table-th"> # </th>
            <th class="text-table-th"> Id IKK </th>
            <th class="text-table-th"> Nama IKU </th>
            <th class="text-table-th"> Nama IKK </th>
            <th class="text-table-th"> Nama Sasaran Kegiatan </th>
            <th class="text-table-th"> Progress Kegiatan TW2 </th>
            <th class="text-table-th"> Kendala Permasalahan TW2 </th>
            <th class="text-table-th"> Strategi Tidak Lanjut TW2 </th>
            <th class="text-table-th"> Link Bukti Dukung TW2 </th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($tw2 as $iku) : ?>
            <tr class="text-table-td">
                <td><?= $no++; ?></td>
                <td><?= $iku['id_ikk'] ?></td>
                <td><?= $iku['nama_iku'] ?></td>
                <td><?= $iku['nama_ikk'] ?></td>
                <td><?= $iku['nama_sasaran_kegiatan'] ?></td>
                <td><?= $iku['progres_kegiatan_tw2'] ?></td>
                <td><?= $iku['kendala_permasalahan_tw2'] ?></td>
                <td><?= $iku['strategi_tidak_lanjut_tw2'] ?></td>
                <td><?= $iku['link_bukti_dukung_tw2'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>