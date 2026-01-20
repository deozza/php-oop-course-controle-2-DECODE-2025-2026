<?php

namespace App\Lib\Controllers;

use App\Lib\Http\Request;
use App\Lib\Http\Response;

abstract class AbstractController
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function json(array $data, int $status = 200): Response
    {
        $response = new Response();
        $response->setStatus($status);
        $response->setContent(json_encode($data));
        $response->addHeader('Content-Type', 'application/json');

        return $response;
    }
}

