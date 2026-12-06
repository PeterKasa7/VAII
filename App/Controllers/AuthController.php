<?php

namespace App\Controllers;

use App\Auth\AppIdentity;
use App\Configuration;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 * Prihlásenie, registrácia a odhlásenie používateľov (tabuľka `users`, model App\Models\User).
 * Prihlasovanie rieši App\Auth\DbAuthenticator, ktorý je nastavený v App\Configuration::AUTH_CLASS.
 */
class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * GET zobrazí prihlasovací formulár, POST overí meno a heslo.
     */
    public function login(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $username = trim((string)$request->post('username'));
            $password = (string)$request->post('password');

            if ($this->app->getAuthenticator()->login($username, $password)) {
                session_regenerate_id(true); // nové ID session po prihlásení
                return $this->redirect($this->url('catalog.index'));
            }
            $message = 'Nesprávne meno alebo heslo.';
        }

        return $this->html(['message' => $message]);
    }

    /**
     * GET zobrazí registračný formulár, POST vytvorí nový účet s rolou čitateľ a rovno ho prihlási.
     */
    public function register(Request $request): Response
    {
        $message = null;
        $username = '';

        if ($request->isPost()) {
            $username = trim((string)$request->post('username'));
            $password = (string)$request->post('password');
            $password2 = (string)$request->post('password2');

            if ($username === '' || strlen($username) > 50) {
                $message = 'Zadajte meno (najviac 50 znakov).';
            } elseif (strlen($password) < 6) {
                $message = 'Heslo musí mať aspoň 6 znakov.';
            } elseif ($password !== $password2) {
                $message = 'Heslá sa nezhodujú.';
            } elseif (count(User::getAll('username = ?', [$username])) > 0) {
                $message = 'Toto meno je už obsadené.';
            } else {
                $user = new User();
                $user->username = $username;
                $user->password_hash = password_hash($password, PASSWORD_DEFAULT);
                $user->role = AppIdentity::ROLE_READER;
                $user->save();

                $this->app->getAuthenticator()->login($username, $password);
                session_regenerate_id(true);
                return $this->redirect($this->url('catalog.index'));
            }
        }

        return $this->html(['message' => $message, 'username' => $username]);
    }

    /**
     * Odhlási používateľa a presmeruje ho na úvodnú stránku.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }
}
