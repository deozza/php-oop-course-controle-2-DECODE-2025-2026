<?php

namespace App\Controllers\API;

use App\Lib\Controllers\AbstractController;
use App\Lib\Http\Request;
use App\Lib\Http\Response;

class PostBlogController extends AbstractController
{
    public function process(Request $request): Response
    {
        return new Response('hello world', 200, ['Content-Type' => 'text/plain']);
    }
}
