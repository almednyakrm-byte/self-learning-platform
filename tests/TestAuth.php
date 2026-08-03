<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class TestAuth extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(Database::class);
        $dbMock->method('getUser')
            ->with('test@example.com', 'password123')
            ->willReturn(['id' => 1, 'email' => 'test@example.com']);

        // Set up auth with mock database
        $this->auth->setDatabase($dbMock);

        // Attempt to login
        $result = $this->auth->login('test@example.com', 'password123');

        // Assert login success
        $this->assertTrue($result);
        $this->assertEquals($_SESSION['user_id'], 1);
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(Database::class);
        $dbMock->method('getUser')
            ->with('test@example.com', 'wrongpassword')
            ->willReturn(null);

        // Set up auth with mock database
        $this->auth->setDatabase($dbMock);

        // Attempt to login
        $result = $this->auth->login('test@example.com', 'wrongpassword');

        // Assert login failure
        $this->assertFalse($result);
        $this->assertNull($_SESSION['user_id']);
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(Database::class);
        $dbMock->method('addUser')
            ->with('test@example.com', 'password123')
            ->willReturn(1);

        // Set up auth with mock database
        $this->auth->setDatabase($dbMock);

        // Attempt to register
        $result = $this->auth->register('test@example.com', 'password123');

        // Assert register success
        $this->assertTrue($result);
        $this->assertEquals($_SESSION['user_id'], 1);
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(Database::class);
        $dbMock->method('addUser')
            ->with('test@example.com', 'password123')
            ->willReturn(0);

        // Set up auth with mock database
        $this->auth->setDatabase($dbMock);

        // Attempt to register
        $result = $this->auth->register('test@example.com', 'password123');

        // Assert register failure
        $this->assertFalse($result);
        $this->assertNull($_SESSION['user_id']);
    }
}