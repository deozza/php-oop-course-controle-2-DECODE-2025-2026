<?php

namespace App\Controllers\Api;

use App\Lib\Controllers\AbstractController;
use App\Repositories\BlogRepository;
use App\Repositories\CommentRepository;
use App\Lib\Http\Response;

class BlogController extends AbstractController
{

    public function index()
    {
        $repo = new BlogRepository();
        $posts = $repo->findAll();

        return $this->json($posts);
    }

    public function show(): Response
{
    $blogRepo = new BlogRepository();
    $commentRepo = new CommentRepository();

    $id = $this->request->getSlug('id');
    $blog = $blogRepo->find($id);
    if (!$blog) {
        return $this->json(['error' => 'Blog not found'], 404);
    }

    $comments = $commentRepo->findByBlogId($id);

    return $this->json([
        'blog' => $blog,
        'comments' => $comments
    ]);
}

}
