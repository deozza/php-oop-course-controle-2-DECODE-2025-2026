<?php

namespace App\Controllers\API\Users;

use App\Lib\Controllers\AbstractController;
use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Repositories\UserRepository;

class GetUserController extends AbstractController
{
    public function process(Request $request): Response
    {
        $userRepository = new UserRepository();

        $user = $userRepository->find($request->getSlug('id'));

        if (empty($user)) {
            return new Response('Utilisateur non trouvé', 404, ['Content-Type' => 'text/html']);
        }

        return new Response(json_encode($user), 200, ['Content-Type' => 'application/json']);
    }
}
