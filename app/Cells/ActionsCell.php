<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;

class ActionsCell extends Cell
{

    public  $id;

    public function render(): string
    {
        return $this->view('actions',['id'=>$this->id]);
    }
}
