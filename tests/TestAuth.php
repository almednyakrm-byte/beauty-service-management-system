<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $mockUser;

    protected function setUp(): void
    {
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);
        $this->mockUser = $this->createMock(User::class);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->mockUser->method('getPassword')->willReturn($password);
        $this->authRepository->method('getUserByUsername')->willReturn($this->mockUser);

        $result = $this->authService->login($username, $password);

        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->method('getUserByUsername')->willReturn(null);

        $result = $this->authService->login($username, $password);

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';
        $email = 'test@example.com';

        $this->mockUser->method('getUsername')->willReturn($username);
        $this->mockUser->method('getEmail')->willReturn($email);
        $this->mockUser->method('getPassword')->willReturn($password);
        $this->authRepository->method('getUserByUsername')->willReturn(null);
        $this->authRepository->method('saveUser')->willReturn($this->mockUser);

        $result = $this->authService->register($username, $password, $email);

        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';
        $email = 'test@example.com';

        $this->authRepository->method('getUserByUsername')->willReturn($this->mockUser);

        $result = $this->authService->register($username, $password, $email);

        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a successful login returns `true`.
- `testLoginFailure`: Tests that a failed login returns `false`.
- `testRegisterSuccess`: Tests that a successful registration returns `true`.
- `testRegisterFailure`: Tests that a failed registration returns `false`.

Note that this is a basic example and you may need to adjust the test cases based on your specific implementation.