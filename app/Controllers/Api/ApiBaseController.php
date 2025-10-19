<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;
use CodeIgniter\RESTful\BaseResource;
use CodeIgniter\RESTful\ResourceController;

class ApiBaseController extends BaseResource
{
    public function responseCreated(string $message="berhasil dibuat",
                                    array $data=null)
    {
        return $this->response
            ->setJSON([
                'success'=>true,
                'code'=>201,
                'message'=>$message,
                'data'=>$data,
                'error'=>null,
                'meta'=>[
                    'path'=>current_url()
                ]
            ])
            ->setStatusCode(201)
            ->send();
    }

    public function responseUpdated(string $message="berhasil diupdate",
                                    array $data=null)
    {
        return $this->response
            ->setJSON([
                'success'=>true,
                'code'=>204,
                'message'=>$message,
                'data'=>$data,
                'error'=>null,
                'meta'=>[
                    'path'=>current_url()
                ]
            ])
            ->setStatusCode(204)
            ->send();
    }

    public function responseDeleted(string $message="berhasil dihapus",
                                    array $data=null)
    {
        return $this->response
            ->setJSON([
                'success'=>true,
                'code'=>204,
                'message'=>$message,
                'data'=>$data,
                'error'=>null,
                'meta'=>[
                    'path'=>current_url()
                ]
            ])
            ->setStatusCode(204)
            ->send();
    }

    public function responseShow(string $message="berhasil",
                                    array $data=null)
    {
        return $this->response
            ->setJSON([
                'success'=>true,
                'code'=>200,
                'message'=>$message,
                'data'=>$data,
                'error'=>null,
                'meta'=>[
                    'path'=>current_url()
                ]
            ])
            ->setStatusCode(200)
            ->send();
    }

    public function responseValidation(string $message="gagal",
                                        array $error=null)
    {
        return $this->response
            ->setJSON([
                'success'=>true,
                'code'=>400,
                'message'=>$message,
                'data'=>null,
                'error'=>$error,
                'meta'=>[
                    'path'=>current_url()
                ]
            ])
            ->setStatusCode(400)
            ->send();
    }
}