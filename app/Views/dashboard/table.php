<section class="dashboard-table">

    <div class="subhead">

        <div class="left">
            <a class="summary">
                <span class="font-400">summary</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-up-right"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 7l-10 10" /><path d="M8 7l9 0l0 9" /></svg>
            </a>
        </div>


        <div class="right">
            <div class="filter">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-filter"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414v7l-6 2v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227z" /></svg>
                <span class="font-400">filter</span>
            </div>
            <div>
                <input type="search" class="icon-search" id="search" placeholder="search">
            </div>
        </div>


    </div>

    <table class="table" id="table">
        <thead>
        <tr>
            <?php foreach ($table->getThead() as $th):?>
                <?=$th?>
            <?php endforeach;?>
        </tr>
        </thead>

        <tbody id="tableBody">
            <?php foreach ($table->getTbody() as $tr):?>

            <tr>
                <?php foreach ($tr as $td):?>

                <?=$td?>

                <?php endforeach;?>

            </tr>
             <?php endforeach;?>
        </tbody>

    </table>

    <div class="pagination" id="pagination">
        <!-- Buttons will be generated here -->
    </div>

</section>

