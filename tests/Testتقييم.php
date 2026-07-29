<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testتقييم extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetتقييم()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM تقييم')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'تقييم 1']]);

        $result = $this->getتقييم();
        $this->assertEquals([['id' => 1, 'name' => 'تقييم 1']], $result);
    }

    public function testPostتقييم()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO تقييم (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'تقييم 2');

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(2);

        $result = $this->postتقييم('تقييم 2');
        $this->assertEquals(2, $result);
    }

    public function testPutتقييم()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE تقييم SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'تقييم 1 updated');

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->putتقييم(1, 'تقييم 1 updated');
        $this->assertEquals(true, $result);
    }

    public function testDeleteتقييم()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM تقييم WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->deleteتقييم(1);
        $this->assertEquals(true, $result);
    }

    private function getتقييم()
    {
        $stmt = $this->pdo->prepare('SELECT * FROM تقييم');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function postتقييم($name)
    {
        $stmt = $this->pdo->prepare('INSERT INTO تقييم (name) VALUES (:name)');
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    private function putتقييم($id, $name)
    {
        $stmt = $this->pdo->prepare('UPDATE تقييم SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    private function deleteتقييم($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM تقييم WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}