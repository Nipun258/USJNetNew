<?php

namespace App\Http\Controllers\SSO;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SSONewController extends Controller
{
    public function loginSso()
    {
        $state = Str::random(40);
        session(['oauth_state' => $state]);
        $query = http_build_query([
            'client_id'     => 'a13b8951-184c-4651-b2a8-398afb63175e',
            'redirect_uri'  => 'http://localhost:8001/auth/callback',
            'response_type' => 'code',
            'scope'         => '',
            'state'         => $state,
        ]);
        return redirect('http://localhost:8000/oauth/authorize?' . $query);
    }

    public function authCallback(Request $request)
    {
        // Verify state to prevent CSRF
        //abort_if($request->state !== session('oauth_state'), 403, 'Invalid state');
        // Exchange code for token
        $response = Http::post('http://localhost:8000/oauth/token', [
            'grant_type'    => 'authorization_code',
            'client_id'     => 'a13b8951-184c-4651-b2a8-398afb63175e',
            'client_secret' => '2CmxxgaWex8iMoZtiiU9gfZI3z9I93u1rlHuwJe2',
            'redirect_uri'  => 'http://localhost:8001/auth/callback',
            'code'          => $request->code,
        ]);

        $request->session()->put($response->json());
        return redirect(route("connect.sso"));
        //$token = $response->json()['access_token'];
        // Step 3: Get user info from SSO server
        //$user = Http::withToken($token)
                    // ->get('http://localhost:8000/api/user')
                     //->json();
        // Now you have the user, log them in or create a session
        //dd($user); // See the SSO user data here
    }

    public function connectUser(Request $request)
    {
        $access_token = $request->session()->get("access_token");
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $access_token
        ])->get("http://localhost:8000/api/user");

        $userArray = $response->json();


        try {

            $email = $userArray['email'];

        } catch (\Throwable $th) {

            return redirect("sso/unknown_User");
        }

        $user = User::where("email", $email)->where("status", 1)->first();

        if (!$user) {

            return redirect("sso/unknown_User");
        }

        Auth::login($user);

        if (Auth()->user()->hasRole(['Super-Admin'])) {

            return redirect()->route("dashboard");

        }else{

            return redirect("sso/unknown_User");

        }
    }

     public function userAvailerbility(Request $request)
    {
        $access_token = $request->session()->get('access_token');
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $access_token
        ])->get("http://localhost:8000/api/availability");

        // if ($response["message"] === "Unauthenticated.") {
        //     echo "ok";
        // }
    }
}
