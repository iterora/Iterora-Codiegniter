<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
          ['id'=>1,'name'=>'anggun'],
          ['id'=>2,'name'=>'dopa'],
          ['id'=>3,'name'=>'uian'],
        ];

        return view('dashboard/table',['users'=>$data]);
    }
}
