<?php

namespace App\Component;

interface CustomCellTable
{
    public function render(array $data):string;
}