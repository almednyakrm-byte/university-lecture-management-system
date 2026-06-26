<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\DomCrawler\Crawler;
use Symfony\Component\Panther\DomCrawler\Form;
use App\Repository\MalhazatRepository;
use App\Service\MalhazatService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

class TestMalhazatController extends PantherTestCase
{
    private $client;
    private $malhazatRepository;
    private $malhazatService;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->malhazatRepository = $this->createMock(MalhazatRepository::class);
        $this->malhazatService = $this->createMock(MalhazatService::class);
    }

    public function testGetMalhazat()
    {
        $this->malhazatRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'title' => 'Title 1'],
                ['id' => 2, 'title' => 'Title 2'],
            ]);

        $this->malhazatService->expects($this->once())
            ->method('getMalhazat')
            ->with($this->malhazatRepository)
            ->willReturn([
                ['id' => 1, 'title' => 'Title 1'],
                ['id' => 2, 'title' => 'Title 2'],
            ]);

        $crawler = $this->client->request('GET', '/malhazat');
        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
        $this->assertSelectorTextContains('table tr', 'Title 1');
        $this->assertSelectorTextContains('table tr', 'Title 2');
    }

    public function testPostMalhazat()
    {
        $this->malhazatRepository->expects($this->once())
            ->method('save')
            ->with(['title' => 'Title 1']);

        $this->malhazatService->expects($this->once())
            ->method('createMalhazat')
            ->with($this->malhazatRepository, ['title' => 'Title 1'])
            ->willReturn(['id' => 1, 'title' => 'Title 1']);

        $crawler = $this->client->request('POST', '/malhazat', ['title' => 'Title 1']);
        $this->assertEquals(Response::HTTP_CREATED, $this->client->getResponse()->getStatusCode());
        $this->assertSelectorTextContains('h2', 'Malhazat created successfully');
    }

    public function testPutMalhazat()
    {
        $this->malhazatRepository->expects($this->once())
            ->method('update')
            ->with(1, ['title' => 'Title 1']);

        $this->malhazatService->expects($this->once())
            ->method('updateMalhazat')
            ->with($this->malhazatRepository, 1, ['title' => 'Title 1'])
            ->willReturn(['id' => 1, 'title' => 'Title 1']);

        $crawler = $this->client->request('PUT', '/malhazat/1', ['title' => 'Title 1']);
        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
        $this->assertSelectorTextContains('h2', 'Malhazat updated successfully');
    }

    public function testDeleteMalhazat()
    {
        $this->malhazatRepository->expects($this->once())
            ->method('delete')
            ->with(1);

        $this->malhazatService->expects($this->once())
            ->method('deleteMalhazat')
            ->with($this->malhazatRepository, 1)
            ->willReturn(true);

        $crawler = $this->client->request('DELETE', '/malhazat/1');
        $this->assertEquals(Response::HTTP_OK, $this->client->getResponse()->getStatusCode());
        $this->assertSelectorTextContains('h2', 'Malhazat deleted successfully');
    }
}


This test file uses the PantherTestCase class to simulate HTTP requests to the MalhazatController. It uses the MockObject class to mock the MalhazatRepository and MalhazatService classes, allowing us to test the controller's behavior without actually interacting with the database.

The testGetMalhazat method tests the GET request to retrieve all malhazats. It expects the malhazatRepository to return a list of malhazats and the malhazatService to return the same list.

The testPostMalhazat method tests the POST request to create a new malhazat. It expects the malhazatRepository to save the new malhazat and the malhazatService to return the created malhazat.

The testPutMalhazat method tests the PUT request to update an existing malhazat. It expects the malhazatRepository to update the malhazat and the malhazatService to return the updated malhazat.

The testDeleteMalhazat method tests the DELETE request to delete a malhazat. It expects the malhazatRepository to delete the malhazat and the malhazatService to return true.

Each test method uses the client to send the corresponding HTTP request and then asserts that the response status code is as expected and that the response body contains the expected text.