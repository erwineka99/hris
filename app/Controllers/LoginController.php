<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Controllers\LoginController as ShieldLoginController;

class LoginController extends ShieldLoginController
{
    /**
     * Override login action to support both email and username login.
     */
    public function loginAction(): RedirectResponse
    {
        // Validate request
        $rules = [
            'email'    => 'required',
            'password' => 'required',
        ];

        if (!$this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $loginValue = trim($this->request->getPost('email'));
        $password   = $this->request->getPost('password');

        // Detect: If no '@' found, it's a username → resolve to email
        if (strpos($loginValue, '@') === false) {
            $userModel = model(UserModel::class);
            $user = $userModel->where('username', $loginValue)->first();

            if (!$user) {
                return redirect()->back()->withInput()->with('error', lang('Auth.badAttempt'));
            }

            // Get the actual email from auth_identities
            $db       = \Config\Database::connect();
            $identity = $db->table('auth_identities')
                ->where('user_id', $user->id)
                ->where('type', 'email_password')
                ->get()
                ->getRowArray();

            if (!$identity) {
                return redirect()->back()->withInput()->with('error', lang('Auth.badAttempt'));
            }

            $loginValue = $identity['secret']; // Swap to actual email
        }

        // Attempt authentication with email + password
        $credentials = [
            'email'    => $loginValue,
            'password' => $password,
        ];

        $remember = (bool) $this->request->getPost('remember');

        /** @var \CodeIgniter\Shield\Authentication\Authenticators\Session $authenticator */
        $authenticator = auth('session')->getAuthenticator();
        $result        = $authenticator->attempt($credentials);

        if (!$result->isOK()) {
            return redirect()->back()->withInput()->with('error', $result->reason());
        }

        // Get redirect URL from config
        $url = config('Auth')->redirects['login'] ?? '/admin/dashboard';

        return redirect()->to($url)->withCookies();
    }
}
