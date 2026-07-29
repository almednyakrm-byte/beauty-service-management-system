<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\MoaaedController;
use App\Repository\MoaaedRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Connection;

class TestMoaaed extends TestCase
{
    private $moaaedController;
    private $moaaedRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(Connection::class);
        $this->moaaedRepository = $this->createMock(MoaaedRepository::class);
        $this->moaaedController = new MoaaedController($this->moaaedRepository);
    }

    public function testGetMoaaeds()
    {
        $this->moaaedRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Moaaed 1'],
                ['id' => 2, 'name' => 'Moaaed 2'],
            ]);

        $request = new Request();
        $response = $this->moaaedController->getMoaaeds($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateMoaaed()
    {
        $this->moaaedRepository->expects($this->once())
            ->method('create')
            ->with(['name' => 'Moaaed 1'])
            ->willReturn(['id' => 1, 'name' => 'Moaaed 1']);

        $request = new Request([], [], ['name' => 'Moaaed 1']);
        $response = $this->moaaedController->createMoaaed($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateMoaaed()
    {
        $this->moaaedRepository->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Moaaed 1'])
            ->willReturn(['id' => 1, 'name' => 'Moaaed 1']);

        $request = new Request([], [], ['name' => 'Moaaed 1']);
        $response = $this->moaaedController->updateMoaaed(1, $request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteMoaaed()
    {
        $this->moaaedRepository->expects($this->once())
            ->method('delete')
            ->with(1);

        $request = new Request();
        $response = $this->moaaedController->deleteMoaaed(1, $request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// MoaaedController.php

namespace App\Controller;

use App\Repository\MoaaedRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class MoaaedController
{
    private $moaaedRepository;

    public function __construct(MoaaedRepository $moaaedRepository)
    {
        $this->moaaedRepository = $moaaedRepository;
    }

    public function getMoaaeds(Request $request)
    {
        $moaaeds = $this->moaaedRepository->findAll();
        return new JsonResponse($moaaeds);
    }

    public function createMoaaed(Request $request)
    {
        $moaaed = $this->moaaedRepository->create($request->request->all());
        return new JsonResponse($moaaed, Response::HTTP_CREATED);
    }

    public function updateMoaaed(int $id, Request $request)
    {
        $moaaed = $this->moaaedRepository->update($id, $request->request->all());
        return new JsonResponse($moaaed);
    }

    public function deleteMoaaed(int $id, Request $request)
    {
        $this->moaaedRepository->delete($id);
        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}