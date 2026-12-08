<?php

namespace Config;

use CodeIgniter\Shield\Authentication\Authenticators\Session;
use CodeIgniter\Shield\Config\Auth as ShieldAuth;

class Auth extends ShieldAuth
{
    public array $authenticators = [
        'session' => Session::class,
    ];

    public string $defaultAuthenticator = 'session';

    public array $authenticationChain = ['session'];

    public bool $allowRegistration = false;

    public bool $allowMagicLinkLogins = false;

    public array $sessionConfig = [
        'field'              => 'user',
        'allowRemembering'   => false,
        'rememberCookieName' => 'remember',
        'rememberLength'     => 30 * DAY,
    ];

    public array $tables = [
        'users'             => 'shield_users',
        'identities'        => 'shield_identities',
        'logins'            => 'shield_logins',
        'token_logins'      => 'shield_token_logins',
        'remember_tokens'   => 'shield_remember_tokens',
        'groups_users'      => 'shield_groups_users',
        'permissions_users' => 'shield_permissions_users',
    ];

    public array $redirects = [
        'register'          => '/login',
        'login'             => '/app',
        'logout'            => '/login',
        'force_reset'       => '/login',
        'permission_denied' => '/login',
        'group_denied'      => '/login',
    ];
}
