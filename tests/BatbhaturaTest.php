<?php
/**
 * Tests for BatBhatura
 */

use PHPUnit\Framework\TestCase;
use Batbhatura\Batbhatura;

class BatbhaturaTest extends TestCase {
    private Batbhatura $instance;

    protected function setUp(): void {
        $this->instance = new Batbhatura(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Batbhatura::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
