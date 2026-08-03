<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProgressRecordsController;
use App\Repository\ProgressRecordsRepository;
use App\Service\ProgressRecordsService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestProgressRecordsController extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(ProgressRecordsRepository::class);
        $this->service = $this->createMock(ProgressRecordsService::class);
        $this->controller = new ProgressRecordsController($this->repository, $this->service);
    }

    public function testGetProgressRecords()
    {
        $expectedData = ['progress_records' => []];
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedData);

        $response = $this->controller->getProgressRecords();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, json_decode($response->getContent(), true));
    }

    public function testGetProgressRecord()
    {
        $expectedData = ['progress_record' => []];
        $this->repository->expects($this->once())
            ->method('getById')
            ->with(1)
            ->willReturn($expectedData);

        $response = $this->controller->getProgressRecord(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, json_decode($response->getContent(), true));
    }

    public function testCreateProgressRecord()
    {
        $data = ['progress_record' => []];
        $this->service->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($data);

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->createProgressRecord($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($data, json_decode($response->getContent(), true));
    }

    public function testUpdateProgressRecord()
    {
        $data = ['progress_record' => []];
        $this->service->expects($this->once())
            ->method('update')
            ->with(1, $data)
            ->willReturn($data);

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->updateProgressRecord(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($data, json_decode($response->getContent(), true));
    }

    public function testDeleteProgressRecord()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->controller->deleteProgressRecord(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testGetProgressRecordNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('getById')
            ->with(1)
            ->willReturn(null);

        $this->controller->getProgressRecord(1);
    }

    public function testDeleteProgressRecordNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willThrowException(new NotFoundHttpException());

        $this->controller->deleteProgressRecord(1);
    }
}