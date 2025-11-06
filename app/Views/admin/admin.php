<?= $this->extend('layout/template-admin') ?>

<?= $this->section('content') ?>
<?php if (session()->getFlashdata('Message')) { ?>
    <div class="alert alert-danger">
        <script>
            alert('<?= session()->getFlashdata('Message') ?> ')
        </script>
    </div>
<?php } ?>
<section class="home">
    <div class="text"><img src="/img/adminpage.png" alt=""></div>
</section>
<?= $this->endsection() ?>