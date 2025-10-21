
<?=$this->extend('templates/dashboard')?>

<?=$this->section('header')?>
<link href="<?=base_url("resources/dashboard-table.css")?>" rel="stylesheet">
<?=$this->endSection()?>

<?=$this->section('content')?>


<div class="header-table">

    <h2 class="fs-32 mb-8"><?=esc($title??"Dashboard")?></h2>


    <div class="head-1">
        <a class="btn btn-primary mr-8 text-500"
           href="<?=esc($linkCreate??"")?>"
        >new customer</a>
    </div>

</div>

<section class="dashboard-table">

    <div class="subhead">
        <div class="search-input">
            <label>
                <input type="search" id="search" placeholder="search">
            </label>
            <button class="btn-search">
                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
            </button>
        </div>
    </div>


    <table class="table" id="table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th></th>
        </tr>
        </thead>

        <tbody id="tableBody">
            <?php foreach ($users as $user):?>
            <tr>
                <td><?=$user['id']?></td>
                <td><?=$user['name']?></td>
                <td><?=view_cell(\App\Cells\ActionsCell::class,['id'=>$user['id']])?></td>
            </tr>
            <?php endforeach;?>
        </tbody>

    </table>

    <div class="pagination" id="pagination">
        <!-- Buttons will be generated here -->
    </div>

</section>



<?=$this->endSection()?>

