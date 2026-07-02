<?php

namespace App\Http\Controllers;

use App\Http\Requests\SSOTokenRequest;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class SSOTokenController extends Controller
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client();
    }
    //
    public function __invoke(SSOTokenRequest $request)
    {
        $request->merge([
            'grant_type'    => 'authorization_code',
        ]);
        $tokenResponse = $this->http->post(
            'https://psusso.psu.ac.th/application/o/token/',
            [
                'form_params' => $request->toArray()
            ]
        );
        throw_unless($tokenResponse->getStatusCode() == 200, new Exception("Invalid response status"));

        $token = json_decode((string) $tokenResponse->getBody(), true);
        $userResponse = $this->http->get('https://psusso.psu.ac.th/application/o/userinfo/', [
            'headers' => [
                'Authorization' => 'Bearer ' . $token['access_token'],
            ],
        ]);
        throw_unless($userResponse->getStatusCode() == 200, new Exception('In valid user'));
        return response()->json([
            'status' => true,
            'code' => 200,
            'data' => json_decode((string) $userResponse->getBody(), true)
        ]);
    }
}
