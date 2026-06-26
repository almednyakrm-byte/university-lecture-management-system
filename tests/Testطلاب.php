<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Service\طلابService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(طلابRepository::class);
        $this->service = $this->createMock(طلابService::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new طلابController($this->repository, $this->service, $this->router);
    }

    public function testGetAll()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Student 1'],
                ['id' => 2, 'name' => 'Student 2'],
            ]);

        $request = new Request();
        $response = $this->controller->getAll($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetOne()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Student 1']);

        $request = new Request();
        $response = $this->controller->getOne($request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreate()
    {
        $this->service->expects($this->once())
            ->method('create')
            ->with(['name' => 'Student 1'])
            ->willReturn(['id' => 1, 'name' => 'Student 1']);

        $request = new Request([], [], ['name' => 'Student 1']);
        $response = $this->controller->create($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdate()
    {
        $this->service->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Student 1'])
            ->willReturn(['id' => 1, 'name' => 'Student 1']);

        $request = new Request([], [], ['name' => 'Student 1']);
        $response = $this->controller->update($request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDelete()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $request = new Request();
        $response = $this->controller->delete($request, 1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// App\Controller\طلابController.php

namespace App\Controller;

use App\Repository\طلابRepository;
use App\Service\طلابService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class طلابController
{
    private $repository;
    private $service;
    private $router;

    public function __construct(طلابRepository $repository, طلابService $service, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->service = $service;
        $this->router = $router;
    }

    public function getAll(Request $request)
    {
        return new Response(json_encode($this->repository->findAll()), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function getOne(Request $request, $id)
    {
        return new Response(json_encode($this->repository->find($id)), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $student = $this->service->create($data);
        return new Response(json_encode($student), Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
    }

    public function update(Request $request, $id)
    {
        $data = json_decode($request->getContent(), true);
        $student = $this->service->update($id, $data);
        return new Response(json_encode($student), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function delete(Request $request, $id)
    {
        $this->repository->delete($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}