<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body onload="triggerBtnClick()">
    <?php if (session()->getFlashdata('Message')) { ?>
        <div class="alert alert-danger">
            <script>
                alert('<?= session()->getFlashdata('Message') ?> ')
            </script>
        </div>
    <?php } ?>
    <a href="/Logout" id="btn"></a>
    <script>
        function triggerBtnClick() {
            document.getElementById('btn').click();
        }
    </script>
</body>

</html>