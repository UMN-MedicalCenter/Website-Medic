<?php

namespace App\Http\Controllers;

use App\Support\DeployTrigger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeployHookController
{
    public function __invoke(Request $request): JsonResponse
    {
        $token = (string) config('services.deploy.token');
        $given = (string) $request->header('X-Deploy-Token');

        if ($token === '' || ! hash_equals($token, $given)) {
            abort(404);
        }

        return response()->json(['status' => DeployTrigger::run()]);
    }
}