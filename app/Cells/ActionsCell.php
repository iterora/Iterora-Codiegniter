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
    public function getCellAsString($id): string
    {
        $this->id = $id;

        return strval($this->view('actions',['id'=>$this->id]));
    }
}
