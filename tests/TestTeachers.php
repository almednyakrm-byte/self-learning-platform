<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\TeachersController;
use App\Repository\TeachersRepository;
use App\Service\TeachersService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class TestTeachers extends TestCase
{
    private $teachersController;
    private $teachersRepository;
    private $teachersService;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->teachersRepository = $this->createMock(TeachersRepository::class);
        $this->teachersService = $this->createMock(TeachersService::class);
        $this->teachersController = new TeachersController($this->teachersService);

        $this->pdoMock->method('prepare')->willReturn($this->pdoMock);
        $this->pdoMock->method('execute')->willReturn(true);
        $this->pdoMock->method('fetchAll')->willReturn([
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Doe'],
        ]);

        $this->teachersRepository->method('getAll')->willReturn($this->pdoMock);
        $this->teachersService->method('getAll')->willReturn($this->pdoMock);
        $this->teachersService->method('create')->willReturn(true);
        $this->teachersService->method('update')->willReturn(true);
        $this->teachersService->method('delete')->willReturn(true);
    }

    public function testGetAll()
    {
        $response = $this->teachersController->getAll();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreate()
    {
        $request = new Request();
        $request->request->set('name', 'John Doe');
        $response = $this->teachersController->create($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $request = new Request();
        $request->request->set('id', 1);
        $request->request->set('name', 'Jane Doe');
        $response = $this->teachersController->update($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $request = new Request();
        $request->request->set('id', 1);
        $response = $this->teachersController->delete($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }
}



// TeachersController.php
namespace App\Controller;

use App\Service\TeachersService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class TeachersController
{
    private $teachersService;

    public function __construct(TeachersService $teachersService)
    {
        $this->teachersService = $teachersService;
    }

    public function getAll()
    {
        return new JsonResponse($this->teachersService->getAll());
    }

    public function create(Request $request)
    {
        $this->teachersService->create($request->request->all());
        return new JsonResponse(null, Response::HTTP_CREATED);
    }

    public function update(Request $request)
    {
        $this->teachersService->update($request->request->all());
        return new JsonResponse(null, Response::HTTP_OK);
    }

    public function delete(Request $request)
    {
        $this->teachersService->delete($request->request->get('id'));
        return new JsonResponse(null, Response::HTTP_OK);
    }
}



// TeachersService.php
namespace App\Service;

use PDO;

class TeachersService
{
    public function getAll()
    {
        // Mocked PDO statement
        // In a real scenario, you would query the database here
        return new PDO();
    }

    public function create(array $data)
    {
        // Mocked PDO statement
        // In a real scenario, you would insert the data into the database here
        return true;
    }

    public function update(array $data)
    {
        // Mocked PDO statement
        // In a real scenario, you would update the data in the database here
        return true;
    }

    public function delete(int $id)
    {
        // Mocked PDO statement
        // In a real scenario, you would delete the data from the database here
        return true;
    }
}



// TeachersRepository.php
namespace App\Repository;

class TeachersRepository
{
    public function getAll()
    {
        // Mocked PDO statement
        // In a real scenario, you would query the database here
        return new PDO();
    }
}