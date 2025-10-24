
<div class="bg-layer1 my-12 p-16 br-round border">
    <?= form_open($form->getAction())?>
    <?php foreach ($form->getFormWidget() as $item):?>

        <?= $item?>

    <?php endforeach;?>

    <div class="form-submit">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
    <?= form_close()?>
</div>
