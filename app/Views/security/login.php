<!--menampilkan list semua error-->
<?php //= validation_list_errors() ?>

<!--untuk sebagian error
 bisa menggunakan template baca : https://codeigniter.com/user_guide/libraries/validation.html
-->
<?= validation_show_error(esc($usernameField??"")) ?>


<?php if (session()->getFlashdata('message')): ?>
        <?= esc(session()->getFlashdata('message')) ?>
<?php endif; ?>

<?= form_open(esc($route ?? 'error-path')) ?>

    <input type="text" name="<?=esc($usernameField??"")?>" value="<?= set_value(esc($usernameField??"")) ?>" size="50">

    <input type="text" name="<?=esc($passwordField??"")?>" value="<?= set_value(esc($passwordField??"")) ?>" size="50">


<?= csrf_field() ?>

    <div><input type="submit" value="Submit"></div>

<?= form_close() ?>