<?php

namespace App\Tests\Controller;

use App\Controller\ProfessorController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Zend\Diactoros\Response;
use Zend\Diactoros\Response\JsonResponse;
use Zend\Diactoros\ServerRequest;
use Zend\Diactoros\Uri;

class TestProfessorController extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(\PDO::class);
        $this->controller = new ProfessorController($this->pdoMock);
    }

    public function testGetProfessors()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM professors')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new ServerRequest('GET', new Uri('/professors'));
        $response = $this->controller->getProfessors($request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertInstanceOf(JsonResponse::class, $response);
    }

    public function testCreateProfessor()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO professors (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new ServerRequest('POST', new Uri('/professors'), [], json_encode($data));
        $response = $this->controller->createProfessor($request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertInstanceOf(JsonResponse::class, $response);
    }

    public function testUpdateProfessor()
    {
        $data = [
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE professors SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new ServerRequest('PUT', new Uri('/professors/1'), [], json_encode($data));
        $response = $this->controller->updateProfessor($request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertInstanceOf(JsonResponse::class, $response);
    }

    public function testDeleteProfessor()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM professors WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new ServerRequest('DELETE', new Uri('/professors/1'));
        $response = $this->controller->deleteProfessor($request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertInstanceOf(JsonResponse::class, $response);
    }
}


This test file covers the CRUD operations for the 'مدرس' module using mocked PDO statements. It tests the GET, POST, PUT, and DELETE requests for the professors endpoint. The test cases verify that the correct responses are returned for each operation.