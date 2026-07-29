<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\PaymentController;
use App\Repository\PaymentRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testدفع extends TestCase
{
    private $paymentController;
    private $paymentRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->paymentRepository = $this->createMock(PaymentRepository::class);
        $this->pdo = $this->createMock(PDO::class);
        $this->paymentController = new PaymentController($this->paymentRepository, $this->pdo);
    }

    public function testGetPayment()
    {
        $expectedResponse = ['payment' => 'test payment'];
        $this->paymentRepository->expects($this->once())
            ->method('getPayment')
            ->willReturn($expectedResponse);
        $response = $this->paymentController->getPayment(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreatePayment()
    {
        $expectedResponse = ['message' => 'payment created successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('exec')
            ->willReturn(1);
        $response = $this->paymentController->createPayment(['name' => 'test payment']);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdatePayment()
    {
        $expectedResponse = ['message' => 'payment updated successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('exec')
            ->willReturn(1);
        $response = $this->paymentController->updatePayment(1, ['name' => 'test payment']);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeletePayment()
    {
        $expectedResponse = ['message' => 'payment deleted successfully'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('exec')
            ->willReturn(1);
        $response = $this->paymentController->deletePayment(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// PaymentController.php

namespace App\Controller;

use App\Repository\PaymentRepository;
use PDO;

class PaymentController
{
    private $paymentRepository;
    private $pdo;

    public function __construct(PaymentRepository $paymentRepository, PDO $pdo)
    {
        $this->paymentRepository = $paymentRepository;
        $this->pdo = $pdo;
    }

    public function getPayment($id)
    {
        return $this->paymentRepository->getPayment($id);
    }

    public function createPayment($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO payments (name) VALUES (:name)');
        $stmt->execute([':name' => $data['name']]);
        return ['message' => 'payment created successfully'];
    }

    public function updatePayment($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE payments SET name = :name WHERE id = :id');
        $stmt->execute([':name' => $data['name'], ':id' => $id]);
        return ['message' => 'payment updated successfully'];
    }

    public function deletePayment($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM payments WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return ['message' => 'payment deleted successfully'];
    }
}