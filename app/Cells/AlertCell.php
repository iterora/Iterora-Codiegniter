<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;

class AlertCell extends Cell
{
   public $alertType;
   public $message;
    public function render(): string
    {
        return $this->view('alert',['alertType'=>$this->alertType,'message'=>$this->message]);
    }
}
