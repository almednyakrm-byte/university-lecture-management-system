<?php

namespace App\Tests\Controller;

use App\Controller\MaterialController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestMaterial extends TestCase
{
    private $materialController;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->materialController = new MaterialController($this->pdoMock);
    }

    public function testGetMaterials()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM materials')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->materialController->getMaterials();
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateMaterial()
    {
        $request = new Request([], [], [], [], [], ['CONTENT_TYPE' => 'application/json'], '{"name": "Material 1"}');
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO materials (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('commit');

        $response = $this->materialController->createMaterial($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateMaterial()
    {
        $request = new Request([], [], [], [], [], ['CONTENT_TYPE' => 'application/json'], '{"name": "Material 1"}');
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE materials SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('commit');

        $response = $this->materialController->updateMaterial(1, $request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteMaterial()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM materials WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('commit');

        $response = $this->materialController->deleteMaterial(1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}