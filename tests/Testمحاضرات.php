<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MahadaratController;
use App\Repository\MahadaratRepository;
use App\Entity\Mahadarat;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestMahadarat extends TestCase
{
    private $controller;
    private $repository;
    private $mahadarat;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(MahadaratRepository::class);
        $this->mahadarat = new Mahadarat();
        $this->controller = new MahadaratController($this->repository);
    }

    public function testGetMahadarat()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([$this->mahadarat]);

        $request = new Request();
        $response = $this->controller->getMahadarat($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetMahadaratById()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->mahadarat);

        $request = new Request();
        $response = $this->controller->getMahadaratById($request, 1);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetMahadaratByIdNotFound()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->controller->getMahadaratById($request, 1);
    }

    public function testCreateMahadarat()
    {
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->mahadarat);

        $request = new Request();
        $request->request->set('title', 'Mahadarat Title');
        $request->request->set('description', 'Mahadarat Description');
        $response = $this->controller->createMahadarat($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateMahadarat()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->mahadarat);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->mahadarat);

        $request = new Request();
        $request->request->set('title', 'Updated Mahadarat Title');
        $request->request->set('description', 'Updated Mahadarat Description');
        $response = $this->controller->updateMahadarat($request, 1);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateMahadaratNotFound()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->controller->updateMahadarat($request, 1);
    }

    public function testDeleteMahadarat()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->mahadarat);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($this->mahadarat);

        $request = new Request();
        $response = $this->controller->deleteMahadarat($request, 1);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteMahadaratNotFound()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->controller->deleteMahadarat($request, 1);
    }
}