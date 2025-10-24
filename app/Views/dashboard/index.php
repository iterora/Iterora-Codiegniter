<?=$this->extend('templates/dashboard')?>

<?=$this->section('content')?>

<div class="header">

    <div class="header-left">
        <h2 class="fs-32 mb-8"><?=esc($title??"Dashboard")?></h2>
    </div>


    <div class="header-right">
        <?php if ($linkCreate == true):?>
        <a class="btn btn-primary mr-8 text-500"
           href="<?=current_url()."/create"?>"
        >new customer</a>
        <?php endif;?>
    </div>
</div>


<div class="footer">
    <?=$content??"empty"?>
</div>

<?=$this->endSection()?>
