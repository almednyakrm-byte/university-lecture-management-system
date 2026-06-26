<?php

namespace App\Tests\Controller;

use App\Controller\ProfessorController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestProfessorController extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new ProfessorController($this->pdoMock);
    }

    public function testGetProfessors()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM professors')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getProfessors();
        $this->assertEquals(200, $response->getStatusCode());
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

        $response = $this->controller->createProfessor($data);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateProfessor()
    {
        $data = [
            'id' => 1,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE professors SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->updateProfessor($data);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteProfessor()
    {
        $id = 1;

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM professors WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->deleteProfessor($id);
        $this->assertEquals(200, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'اساتذة' module. It uses PHPUnit's mocking feature to simulate the PDO statements. The `setUp` method is used to create a new instance of the `ProfessorController` class with a mocked PDO object. Each test method covers a specific operation: `getProfessors`, `createProfessor`, `updateProfessor`, and `deleteProfessor`.