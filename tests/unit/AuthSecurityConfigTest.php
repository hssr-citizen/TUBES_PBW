<?php

use CodeIgniter\Test\CIUnitTestCase;
use Config\Auth;
use Config\AuthGroups;
use Config\Cookie;
use Config\Security;
use Config\Session;

/**
 * @internal
 */
final class AuthSecurityConfigTest extends CIUnitTestCase
{
    public function testShieldAuthUsesPrivateSessionAuthenticationWithoutPersistentLogin(): void
    {
        $auth = new Auth();

        $this->assertSame('session', $auth->defaultAuthenticator);
        $this->assertFalse($auth->allowRegistration);
        $this->assertFalse($auth->allowMagicLinkLogins);
        $this->assertFalse($auth->sessionConfig['allowRemembering']);
        $this->assertSame('shield_users', $auth->tables['users']);
        $this->assertSame('shield_identities', $auth->tables['identities']);
    }

    public function testShieldGroupsAndSessionCookiesUseSecureAppSettings(): void
    {
        $groups = new AuthGroups();
        $session = new Session();
        $cookie = new Cookie();
        $security = new Security();

        $this->assertSame(['staff', 'manager', 'owner'], array_keys($groups->groups));
        $this->assertGreaterThan(0, $session->expiration);
        $this->assertSame(300, $session->timeToUpdate);
        $this->assertTrue($session->regenerateDestroy);
        $expectedSessionPath = PHP_OS_FAMILY === 'Windows' && ENVIRONMENT === 'development'
            ? sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'inventaris-gudang-sepatu-' . substr(hash('sha256', ROOTPATH), 0, 12)
            : WRITEPATH . 'session';
        $this->assertSame($expectedSessionPath, $session->savePath);
        $this->assertTrue($cookie->httponly);
        $this->assertSame(ENVIRONMENT === 'production', $cookie->secure);
        $this->assertContains($cookie->samesite, ['Lax', 'Strict']);
        $this->assertSame('session', $security->csrfProtection);
        $this->assertTrue($security->tokenRandomize);
    }

    public function testShieldPasswordServiceStoresOnlyOneWayHashes(): void
    {
        $password = 'Unit-Test-Password!2026';
        $passwords = service('passwords');
        $hash = $passwords->hash($password);

        $this->assertNotSame($password, $hash);
        $this->assertTrue($passwords->verify($password, $hash));
        $this->assertFalse($passwords->verify('wrong-password', $hash));
    }
}
