<?php

namespace App\Security;

use Symfony\Component\Security\Core\User\UserInterface;

/***
 * Kelas ini dibuat untuk menghadapi result array,
 * tidak seperti symfony yang menggunakan doctrine sehingga bisa return
 * object user yang implement UserInterface
*/
interface UserFactoryInterface
{
    public function createFromArray(array $data):UserInterface;
}