<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PasswordChangeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
            'password' => Hash::make($request->input['password']),
            'password_updated_at' => now(),
        ])->save();

        return redirect("/");
    }
}
