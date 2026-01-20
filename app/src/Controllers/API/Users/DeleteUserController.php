<?php


namespace App\Controllers\API\Users;

use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Repositories\UserRepository;

class DeleteUserController extends AbstractController
{
    public function process(Request $request): Response
    {
        $userRepository = new UserRepository();

        $user = $userRepository->find($request->getSlug('id'));

        if (empty($user)) {
            return new Response(json_encode(['error' => 'not found']), 404, ['Content-Type' => 'application/json']);
        }

        $userRepository->remove($user);

        return new Response('Utilisateur supprimé', 200, ['Content-Type' => 'application/json']);
    }
}
