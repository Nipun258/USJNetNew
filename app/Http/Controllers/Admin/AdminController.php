<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class AdminController extends Controller implements HasMiddleware
{


    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('role_or_permission:dashbord.view|perofile.view'),
        ];
    }

    public function index(Request $request)
{
    $applications = [];
    $ssoAccessToken = $request->session()->get('access_token'); // Get token from session
    try {
        // Pass the token as a Bearer token in the headers
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $ssoAccessToken,
            'Accept'        => 'application/json',
        ])->get('http://localhost:8000/api/applications');
        if ($response->successful()) {
            $data = $response->json();
            $applications = is_array($data) ? $data : [];
        }
    } catch (\Exception $e) {
        $applications = [];
    }
    return view('admin.index', compact('applications'));
}

    public function ProfileView()
    {
        $id = Auth::user()->id;
        $user = User::find($id);
        $roles = Role::all();
        return view('admin.profile', compact('user', 'roles'));
    }


}
