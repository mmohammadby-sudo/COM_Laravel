<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\Otp;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtp;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Annotations\JsonContent;

use function PHPSTORM_META\type;

class UserController extends Controller
{

    use AuthorizesRequests;
    public function logout()
    {
        Auth::logout();
        return 'logout successflly'; //may make Redirect('/');    
    }


    #[OA\Post(
        path: 'api\login',
        summary: "Login API",
        tags:['Users'],
        security: ["bearerAuth" => []],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'email', type: 'string'),
                    new OA\Property(property: 'password', type: 'string'),
                ]
            ),

        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'responsse',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'logged in successfully')
                    ]
                )

            ),
            new OA\Response(response: 404, description: 'not found')
        ]
    )]

    public function login(Request $request)
    {

        $user = User::where('email', $request->email)->first();
        if (is_null($user))
            return response()->json(['message' => 'user not found'], 401);

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('auth-tokenUser')->plainTextToken;

        // dd([
        //     'role' => $user->getRoleNames(),
        //     'can_create_product' => $user->can('product.getAllProduct'),
        // ]);
        return Response()->json([
            'message' => __('messages.login_success'),
            'token'   => $token
        ], 200);
    }




    public function register(UserRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        //  $this->authorize('create', $user);
        if ($user && $user->email_verified_at != null)
            return response()->json(['message' => 'Email already registered'], 400);

        $otp  = rand(100000, 999999);

        if ($user && $user->email_verified_at == null) {
            //resend otp if user registered in user talbe
            Otp::updateOrCreate(
                ['user_id' => $user->id],
                ['otp' => $otp, 'expires_at' => now()->addMinutes(10)]
            );

            ///$user->notify(new SendOtpNotification($otp));
            return response()->json(['message' =>  __('messages.OTPRe-sent')]);
        }

        if (!$user) {
            $user = User::create([
                'name' => $request->input('name'),
                'password' => Hash::make($request->input('password')),
                'email' => $request->input('email'),
                'userType' => $request->input('userType')
            ]);

            if ($user->userType === 'admin') {
                $user->syncRoles(['admin']);
            } else {
                $user->syncRoles(['user']);
            }



            //create otp and send it via email

            Otp::create([
                'user_id' => $user->id,
                'otp' => $otp,
                'expires_at' => now()->addMinutes(10)
            ]);
        }
        Mail::to($user->email)->send(new SendOtp($otp)); // find it in the logs file 

        return Response()->json([
            'message' => 'The account has been created. Please enter the OTP sent to your email to activate your account',
            'user' => new UserResource($user)
        ]);
    }







    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
            'email' => 'required',
        ]);


        $user = User::where('email', $request->email)->first();

        if (is_null($user))
            return response()->json(['message' => 'user not found'], 401);

        $selectedOtp = Otp::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now());


        if (!$selectedOtp) {
            return response()->json(['message' => __('messages.ExpiredOTP')]);
        }

        $user->email_verified_at = now();
        $user->save();


        $selectedOtp->delete();
        return response()->json(['messages' => __('messages.Activated')]);
    }










    public function sendResetLinkToResetPassword(Request $request)
    {


        $request->validate(['email' => 'required']);

        $statusLink = Password::sendResetLink($request->only('email'));

        return $statusLink === Password::RESET_LINK_SENT
            ? response()->json(['message' => $statusLink], 200)
            : response()->json(['message' => $statusLink], 400);
    }









    public function resetPassword(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
            'token' => 'required',
        ]);

        $restStatus = Password::reset(
            $request->only('email', 'password', 'token', 'password_confirmation'),

            function ($user, $password) {
                $user->password = bcrypt($password);
                $user->save();
            }
        );


        return $restStatus === Password::PASSWORD_RESET
            ? response()->json(['message' => __('messages.passwordResetSuccessfuly')], 200)
            : response()->json(['message' => $restStatus], 400);
    }







    public function changePassword(Request $request)
    {

        /** @var \App\Models\User $user */
        //as a model 
        $user = Auth::user();
        $request->validate([
            'oldPassword' => 'required',
            'newPassword' => 'required|min:6',
        ]);


        if (! Hash::check($request->oldPassword, $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect'
            ], 400);
        }
        $user->update([
            'password' => bcrypt($request->newPassword)
        ]);


        return response()->json([
            'message' => 'Password changed successfully'
        ], 200);
    }







    public function getUsers()
    {

        $this->authorize('viewAllUsers');  //Gate 
        $user = User::get();
        return Response()->json($user);
    }





    public function getProfile()
    {
        $this->authorize('getProfile', Auth::User());
        return new UserResource(Auth::User());
    }


    public function deleteUser(string $lang, string $id)
    {

        $user = User::find($id);


        $this->authorize('delete', $user);

        $user->delete();

        return response()->json([
            'Message' => __('messages.userDeleted_successfuly')
        ]);
    }

    public function editProfile(UserRequest $request)
    {
        //use gate
        /** @var \App\Models\User $user */
        $user = Auth::user();


        if (Gate::denies('canEditProfile', $request->email)) {
            return response()->json([
                'message' => __('messages.notAllowedToEdit')
            ]);
        }
        $data = [
            'email' => $request->input('email'),
            'name' => $request->input('name')
        ];


        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if (Auth::user()->userType === 'admin') // admin can change the type user 
        {
            $data['userType'] = $request->userType;
        }


        $user->update($data);
        return Response()->json([
            'message' => 'The account has been updated.',
            'user' => new UserResource($user)
        ]);
    }

    #[OA\Post(
        path: '/api/token',
        summary: 'Get User Token',
        tags: ['Products'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(property: 'email', type: 'string'),
                    new OA\Property(property: 'password', type: 'string'),
                    new OA\Property(property: 'device_name', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Returne Token Successfully ',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'token', type: 'string', example: '1|abc123tokenexample')
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Invalid credentials')
        ]
    )]
    public function token(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials.'
            ], 401);
        }

        // Delete old tokens 
        $user->tokens()->where('name', $request->device_name)->delete();

        // Create new token
        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }
}
