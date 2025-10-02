<?php

namespace App\Http\Controllers;

use App\Events\VerifyEmail;
use App\Events\VerifyEmailByCode;
use App\Events\VerifyMobileByCode;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Listeners\VerifyEmailByCodeFired;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    public function active_code(Request $request)
    {
        $request->validate([
        'code_type' => 'required|in:email,mobile',
        'code'=>'required|integer'
        ]);
        if ($request->code_type == 'mobile') {
            if($request->code == authApi()->user()->mobile_code){
                $user = authApi()->user();
                $user->mobile_code = null;
                $user->mobile_verified_at = now();
                $user->save();
                $message =__('main.mobile_active_successfully');
            }else{
                $message =__('main.wrong_code');
            }
        } elseif ($request->code_type == 'email') {
            if($request->code == authApi()->user()->email_code){
                $user = authApi()->user();
                $user->email_code = null;
                $user->email_verified_at = now();
                $user->save();
                $message =__('main.email_active_successfully');
            }else{
                $message =__('main.wrong_code');
            }
        }

        return res_data([], $message);
    }



    public function ResendActiveCode(Request $request)
    {
        $data = $request->validate([
            'code_type' => 'required|in:email,mobile'
        ]);
        $user = User::find(authApi()->id());
        if ($request->code_type == 'mobile') {
            event(new VerifyMobileByCode($user));
        $message = __('main.code_to_active_mobile');
    } elseif ($request->code_type == 'email') {
        event(new VerifyEmail($user));
        $message = __('main.code_send_to_mail');
            return res_data([], $message);
        }
    }


    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($request->password);
        $data['mobile'] = ltrim($request->mobile, '0');
        $data['email_code'] = rand(00000, 99999);
        $data['mobile_code'] = rand(00000, 99999);
        $user = User::create($data);
        $credentials = ['email' => $user->email, 'password' => $request->password];

        return $this->login($credentials);
    }

    /**
     * Get a JWT via given credentials.
     *
     */
    public function login(array $creden = null)
    {
        $credentials = [
            'password' => request('password'),
        ];
        if (filter_var(request('account'), filter: FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = request('account');
        } elseif (intval(request('account'))) {
            $credentials['mobile'] = ltrim(request('account'), '0');
        }

        $attemp = !empty($creden) ? $creden : $credentials;

        if (!$token = authApi()->attempt($attemp)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $data = [];
        $data['token'] = $this->respondWithToken($token)->original;
        $data['need_mobile_verified'] = authApi()->user()->mobile_verified_at == null;
        $data['need_email_verified'] = authApi()->user()->email_verified_at == null;

        return res_data($data, __('main.login.msg'));
    }

    /**
     * Get the authenticated User.
     *
     */
    public function me()
    {
        $user = authApi()->user()->only('id', 'name', 'email', 'mobile');
        $message = trans('main.user_data', ['id' => authApi()->user()->id]);
        return res_data($user, $message);

    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        authApi()->logout();

        return res_data([], __('main.logout.msg'));
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        $token = $this->respondWithToken(authApi()->refresh());
        return res_data($token);
        // change token in header request by bearer token instead of token
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => authApi()->factory()->getTTL() * 60
        ]);
    }
}
