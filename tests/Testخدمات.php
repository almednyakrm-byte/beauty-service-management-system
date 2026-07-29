<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ServicesController;
use App\Repository\ServicesRepository;
use App\Entity\Services;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testخدمات extends TestCase
{
    private $servicesController;
    private $servicesRepository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->servicesRepository = $this->createMock(ServicesRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->servicesController = new ServicesController($this->servicesRepository, $this->entityManager);
    }

    public function testGetServices()
    {
        $services = [
            new Services('Service 1'),
            new Services('Service 2'),
        ];

        $this->servicesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($services);

        $response = $this->servicesController->getServices();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($services), $response->getContent());
    }

    public function testGetService()
    {
        $service = new Services('Service 1');

        $this->servicesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($service);

        $response = $this->servicesController->getService(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($service), $response->getContent());
    }

    public function testGetServiceNotFound()
    {
        $this->servicesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->servicesController->getService(1);
    }

    public function testCreateService()
    {
        $service = new Services('Service 1');
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($service);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = new Request();
        $request->request->set('name', 'Service 1');

        $response = $this->servicesController->createService($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($service), $response->getContent());
    }

    public function testUpdateService()
    {
        $service = new Services('Service 1');
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($service);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = new Request();
        $request->request->set('name', 'Service 1');

        $response = $this->servicesController->updateService(1, $request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($service), $response->getContent());
    }

    public function testUpdateServiceNotFound()
    {
        $this->servicesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $request = new Request();
        $request->request->set('name', 'Service 1');

        $this->servicesController->updateService(1, $request);
    }

    public function testDeleteService()
    {
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($this->servicesRepository->find(1));
        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->servicesController->deleteService(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteServiceNotFound()
    {
        $this->servicesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->servicesController->deleteService(1);
    }
}


This test file covers the following scenarios:

1.  **Get all services**: Tests the `getServices` method to ensure it returns a JSON response with all services.
2.  **Get a single service**: Tests the `getService` method to ensure it returns a JSON response with the requested service.
3.  **Get a single service not found**: Tests the `getService` method to ensure it throws a `NotFoundHttpException` when the requested service does not exist.
4.  **Create a new service**: Tests the `createService` method to ensure it creates a new service and returns a JSON response with the created service.
5.  **Update a service**: Tests the `updateService` method to ensure it updates an existing service and returns a JSON response with the updated service.
6.  **Update a service not found**: Tests the `updateService` method to ensure it throws a `NotFoundHttpException` when the requested service does not exist.
7.  **Delete a service**: Tests the `deleteService` method to ensure it deletes an existing service and returns a JSON response with a 204 status code.
8.  **Delete a service not found**: Tests the `deleteService` method to ensure it throws a `NotFoundHttpException` when the requested service does not exist.