<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PasswordChangeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;

class AccountController extends BaseController
{
    /**
     * @param PasswordChangeRequest $request
     *
     * @return RedirectResponse|\Illuminate\Routing\Redirector
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function changePassword(PasswordChangeRequest $request)
    {
        $user = Auth::User();
        if (is_null($user)) {
            return redirect("/");
        }

        // Add new password, and set the password updated_at, so we can actually do something on the site
        $user->forceFill([
            'password' => Hash::make($request->get('password')),
            'password_updated_at' => now(),
        ])->save();

        return redirect("/");
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function twoFactor()
    {
        $user = Auth::User();
        if (is_null($user)) {
            return redirect("/");
        }

        return view('profile.two-factor', [
            'user' => $user
        ]);
    }

    /**
     * @param GenerateNewRecoveryCodes $generate
     *
     * @return \Illuminate\Contracts\Foundation\Application|RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function generateRecoveryCodes(GenerateNewRecoveryCodes $generate)
    {
        $user = Auth::User();
        if (is_null($user)) {
            return redirect("/");
        }

        $generate($user);

        Session::flash('message', __('New recovery codes created'));
        return redirect()->back();
    }
}
