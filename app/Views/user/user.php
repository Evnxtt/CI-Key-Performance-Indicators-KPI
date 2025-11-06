<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<section class="home">
    <?php if (session()->getFlashdata('Message')) { ?>
        <div class="alert alert-danger">
            <script>
                alert('<?= session()->getFlashdata('Message') ?> ')
            </script>
        </div>
    <?php } ?>
    <div class="text"><img src="/img/userpage.png" alt=""></div>
</section>
<?= $this->endsection() ?>