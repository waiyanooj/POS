<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Socialite;
use Illuminate\Support\Facades\Auth;

class SocialLoginController extends Controller
{
    public function redirect($provider){     // This method for request to Google or Github
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider){     // This method for handle callback from Google or Github
        $githubUser = Socialite::driver($provider)->user();
        
        $user = User::updateOrCreate([
            'provider_id' => $githubUser->id,
        ], [
            'name' => $githubUser->name == null ? $githubUser->nickname : $githubUser->name,    // name for google || nickname for github
            'email' => $githubUser->email,
            'profile' => $githubUser->avatar,
            'provider' => $provider,
            'provider_id' => $githubUser->id,
            'provider_token' => $githubUser->token,
        ]);

        Auth::login($user);
        return to_route('user#home');

    }
}
