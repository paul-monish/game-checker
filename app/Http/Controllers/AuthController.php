<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;
use illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\Facades\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{

    public function login(){
        return view ('website.login');
    }
    public function authentication(Request $req)
    {
        
        if (!empty($req->email) && !empty($req->password)) {
            $userFind = User::where('email', $req->email)->first();
            
            if ($userFind) {
                if (Hash::check($req->password, $userFind->password)) {
                    Auth::login($userFind);
                    if (Auth::check()) {
                        if (Auth::user()->role != 1) {
                            return redirect()->intended('play-game');
                        } else {
                            return redirect(route('admin'));
                        }
                    } else {
                        return redirect(route('login'));
                    }
                } else {
                    return redirect(route('login'))->with('message', 'Password is not correct');
                }
            } else {
                return redirect(route('login'))->with('message', 'Email not found');
            }
        } else {
            return redirect(route('login'))->with('message', 'please filled required fields');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    public function signup()
    {
        if (Auth::check()) {
            return back();
        } else {
            return view('website.signup');
        }
    }

    public function signup_authentication(Request $request)
    {
        $this->validate($request, [
            'username' => ['required'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            // 'phone' => ['required'],
            // 'image' => ['required', 'mimes:jpeg,png,jpg,max:40000'],
        ]
//         ,
//             [
//                 'image.required' => 'The image field is required.',
//                 'image.mimes' => 'The image must be a file of type: jpeg, png, jpg.',
//                 'image.max' => 'The image must not exceed 40,000 kilobytes (40MB) in size.',
// //                'username.required' => 'The user name field is required.',
//             ]
        );

        $user = new User();
        $user->username = $request->username;
        $user->name = $request->username;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        // $user->phone = $request->phone;
        $user->role = 2;

        // $image = $request->image;

        /** Make a new filename with extension */
        // $filename = time() . rand(1, 30) . '.' . $image->getClientOriginalExtension();

        /**
         * Get real image path using
         * @class Intervention\Image\Facades\Image
         *
         */
        // $img = Image::make($image->getRealPath());

        /** Set image dimension to conserve aspect ratio */
        // $img->fit(300, 300);

        /** Get image stream to store the image else the tmp file will be stored */
        // $img->stream();

        /** Make a new filename with extension */
        // File::put(public_path('user-images/') . $filename, $img);
//        $path = Storage::disk('public')->put('users/' . $filename, $img);

        /** Update the image index in the data array to update the image path to be stored in database */
        // $data['image'] = $filename;

        /** Insert the data in the database */
        // $user->image = $data['image'];
        $user->status = 1; /**CHANGE IT TO ZERO AFTER ADDING EMAIL VERIFICATION*/

        $user->save();
        
        Mail::to($user->email)->send(new WelcomeEmail($user));

          /** To shoot an email */
//        $this->verifyEmail($user->id);


        return redirect()->route('login')->with('success', 'Your account has been created successfully! please login.');
    }


    //execute from user email
    public function user_verified($id)
    {
        $user = User::find($id);
        $user->status = 1;
        $user->save();
        return redirect(route('login'))->with('success', 'Email authorized! You can login now.');
    }

    public function forgotpass()
    {
        return view('website.forgetPassword');
    }
    
    public function sendResetLink(Request $request)
    {
        $email = $request->email;
        
        $status = Password::sendResetLink(
            $request->only('email')
        );
        
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(['success' => 'Password reset link has been sent to your email.']);
        } else {
            return back()->with(['error' => __($status)]);
        }
    }
    
    public function showResetForm(Request $request)
    {
        $token = $request->token;
        $email = $request->email;
        $user = User::where('email', $email)->first();
        if($token){
            return view('website.resetPassword', compact('user'));
        }
        else{
            return redirect()->route('login');
        }
    }
    
    public function reset(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();
        
        return redirect()->route('login')->with(['success' => 'Password has been updated successfully']);
    }

}
