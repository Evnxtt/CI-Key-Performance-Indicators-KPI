<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body onload="triggerBtnClick()">
    <?php foreach ($dataiku as $iku) : ?>
    <?php endforeach; ?>
    <a id="btn" href="/RedirectTw1/<?= $iku['id_capaian1']; ?>">
    </a>
    <script>
        function triggerBtnClick() {
            document.getElementById('btn').click();
        }
    </script>
</body>

</html>