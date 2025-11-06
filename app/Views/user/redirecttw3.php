<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body onload="triggerBtnClick()">
    <form action="/RedirectTw3Save/<?= $capaian['id_capaian3']; ?>">
        <input type="hidden" name="id_manage_ikk" placeholder="Progress Kegiatan TW2" value="<?= session()->get('id_manage_ikk'); ?>" required>
        <input type="hidden" name="nama_ikk" placeholder="Progress Kegiatan TW2" value="<?= session()->get('nama_ikk'); ?>" required>
        <input type="hidden" name="nama_iku" placeholder="Progress Kegiatan TW2" value="<?= session()->get('nama_iku');  ?>" required>
        <input type="hidden" name="nama_sasaran_kegiatan" placeholder="Progress Kegiatan TW2" value="<?= session()->get('sasaran_kegiatan'); ?>" required>
        <button type="submit" id="btn" style="display: none;">Submit</button>
    </form>
    <script>
        function triggerBtnClick() {
            document.getElementById('btn').click();
        }
    </script>
</body>

</html>