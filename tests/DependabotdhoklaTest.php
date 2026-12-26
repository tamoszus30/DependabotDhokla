<?php
/**
 * Tests for DependabotDhokla
 */

use PHPUnit\Framework\TestCase;
use Dependabotdhokla\Dependabotdhokla;

class DependabotdhoklaTest extends TestCase {
    private Dependabotdhokla $instance;

    protected function setUp(): void {
        $this->instance = new Dependabotdhokla(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Dependabotdhokla::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
