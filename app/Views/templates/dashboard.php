<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="<?=base_url('resources/main.css')?>">
    <link rel="stylesheet" href="<?=base_url('resources/dashboard.css')?>">
    <link href="<?=base_url("resources/dashboard-table.css")?>" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <?=$this->renderSection('header')?>


</head>


<body class="">

<div class="dashboard-container">



    <?=$this->include('templates/sidebar')?>



    <div class="content">
        <div class="content-header">

            <span class="tooltip tooltip-left" data-tooltip="notification">
            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="1.5"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-bell"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" /></svg>
            </span>

            <img src="https://tabler.io/_next/image?url=%2Favatars%2Fdefault%2F9d119d757ff7d7b36b9d71b86d973fbe.png&w=280&q=85"
                 class="profile" alt="profile">
        </div>

        <div class="content-main">

            <?=$this->renderSection('content')?>

        </div>
    </div>

</div>

<?=$this->renderSection('footer')?>
<script defer src="<?=base_url("resources/main.js")?>"></script>
</body>
</html>