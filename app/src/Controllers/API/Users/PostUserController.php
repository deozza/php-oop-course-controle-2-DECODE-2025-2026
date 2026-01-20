<?php



namespace App\Controllers\API\Users;

use App\Lib\Http\Request;
use App\Lib\Http\Response;
use App\Lib\Controllers\AbstractController;
use App\Managers\UserManager;

class PostUserController extends AbstractController
{
    public function process(Request $request): Response
    {
        $payload = $request->getPayload();
        $data = [];
        if (!empty($payload)) {
            $data = json_decode($payload, true) ?? [];
        }

        if (empty($data['email']) || empty($data['password']) || empty($data['name'])) {
            $error = new Response(json_encode(['success' => false, 'error' => 'name, email and password are required']), 400, ['Content-Type' => 'application/json']);
            return $error;
        }

        $manager = new UserManager();
        $user = $manager->createUser($data);

        $body = [
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ];

        return new Response(json_encode($body), 200, ['Content-Type' => 'application/json']);
    }
}
