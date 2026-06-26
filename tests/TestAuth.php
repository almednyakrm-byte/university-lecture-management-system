<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\User;
use App\Auth\UserRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepository;
    private $session;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->session = $this->createMock(SessionInterface::class);
        $this->authService = new AuthService($this->userRepository, $this->session);
    }

    public function testLoginSuccess()
    {
        $username = 'johnDoe';
        $password = 'password123';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $token = $this->createMock(TokenInterface::class);
        $this->session->expects($this->once())
            ->method('set')
            ->with('_security.main', $token);

        $this->authService->login($username, $password);

        $this->assertTrue($this->session->has('_security.main'));
    }

    public function testLoginFailure()
    {
        $username = 'johnDoe';
        $password = 'wrongPassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authService->login($username, $password);

        $this->assertFalse($this->session->has('_security.main'));
    }

    public function testRegisterSuccess()
    {
        $username = 'newUser';
        $password = 'password123';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->userRepository->expects($this->once())
            ->method('saveUser')
            ->with(new User($username, $password));

        $this->authService->register($username, $password);

        $this->assertTrue($this->userRepository->hasUser($username));
    }

    public function testRegisterFailure()
    {
        $username = 'newUser';
        $password = 'password123';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, 'existingPassword'));

        $this->authService->register($username, $password);

        $this->assertFalse($this->userRepository->hasUser($username));
    }
}


This test file covers the following scenarios:

1.  **Login Success**: Tests that the `login` method successfully logs in a user with the correct credentials.
2.  **Login Failure**: Tests that the `login` method fails to log in a user with incorrect credentials.
3.  **Register Success**: Tests that the `register` method successfully registers a new user with valid credentials.
4.  **Register Failure**: Tests that the `register` method fails to register a new user with existing credentials.

Each test method uses PHPUnit's mocking capabilities to isolate the dependencies of the `AuthService` class and focus on the behavior being tested. The assertions used are `assertTrue` and `assertFalse` to verify the expected outcomes.