<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Thermostat;
use App\Exception\InvalidTemperatureException;

/**
 * Unit tests for Thermostat class
 *
 * Tests individual methods and validation logic to ensure
 * OWASP-compliant security and proper functionality
 */
class ThermostatTest extends TestCase
{
    private Thermostat $thermostat;

    protected function setUp(): void
    {
        $this->thermostat = new Thermostat();
    }

    public function testHeaterTurnsOnWhenRoomIsCold(): void
    {
        $this->thermostat->setCurrentTemp(18);
        $this->thermostat->setDesiredTemp(22);
        $this->thermostat->detectDifference();

        $this->assertTrue(
            $this->thermostat->isHeaterOn(),
            'Heater should turn ON when current temperature is below desired'
        );
    }

    public function testHeaterStaysOffWhenRoomIsWarm(): void
    {
        $this->thermostat->setCurrentTemp(25);
        $this->thermostat->setDesiredTemp(22);
        $this->thermostat->detectDifference();

        $this->assertFalse(
            $this->thermostat->isHeaterOn(),
            'Heater should stay OFF when current temperature exceeds desired'
        );
    }

    public function testHeaterStaysOffWhenRoomIsAtTarget(): void
    {
        $this->thermostat->setCurrentTemp(22);
        $this->thermostat->setDesiredTemp(22);
        $this->thermostat->detectDifference();

        $this->assertFalse(
            $this->thermostat->isHeaterOn(),
            'Heater should stay OFF when current temperature equals desired'
        );
    }

    public function testInvalidCurrentTemperatureTooHighThrowsException(): void
    {
        $this->expectException(InvalidTemperatureException::class);
        $this->expectExceptionMessage('Temperature must be between -50 and 100 degrees Celsius');

        $this->thermostat->setCurrentTemp(150);
    }

    public function testInvalidCurrentTemperatureTooLowThrowsException(): void
    {
        $this->expectException(InvalidTemperatureException::class);
        $this->expectExceptionMessage('Temperature must be between -50 and 100 degrees Celsius');

        $this->thermostat->setCurrentTemp(-60);
    }

    public function testInvalidDesiredTemperatureThrowsException(): void
    {
        $this->expectException(InvalidTemperatureException::class);
        $this->expectExceptionMessage('Temperature must be between -50 and 100 degrees Celsius');

        $this->thermostat->setDesiredTemp(200);
    }

    public function testBoundaryTemperaturesAreAccepted(): void
    {
        // Test minimum boundary
        $this->thermostat->setCurrentTemp(-50);
        $this->assertEquals(-50, $this->thermostat->getCurrentTemp());

        // Test maximum boundary
        $this->thermostat->setDesiredTemp(100);
        $this->assertEquals(100, $this->thermostat->getDesiredTemp());
    }

    public function testBeyondBoundaryTemperaturesAreRejected(): void
    {
        // Test below minimum
        try {
            $this->thermostat->setCurrentTemp(-51);
            $this->fail('Expected InvalidTemperatureException for temperature below minimum');
        } catch (InvalidTemperatureException $e) {
            $this->assertStringContainsString('-50', $e->getMessage());
        }

        // Test above maximum
        try {
            $this->thermostat->setDesiredTemp(101);
            $this->fail('Expected InvalidTemperatureException for temperature above maximum');
        } catch (InvalidTemperatureException $e) {
            $this->assertStringContainsString('100', $e->getMessage());
        }
    }

    public function testStateRemainsUnchangedAfterInvalidInput(): void
    {
        $this->thermostat->setCurrentTemp(20);
        $this->thermostat->setDesiredTemp(22);
        $this->thermostat->detectDifference();

        $initialHeaterState = $this->thermostat->isHeaterOn();
        $initialCurrentTemp = $this->thermostat->getCurrentTemp();

        // Try to set invalid temperature
        try {
            $this->thermostat->setCurrentTemp(150);
        } catch (InvalidTemperatureException $e) {
            // Expected exception
        }

        // Verify state unchanged
        $this->assertEquals(
            $initialHeaterState,
            $this->thermostat->isHeaterOn(),
            'Heater state should remain unchanged after invalid input'
        );
        $this->assertEquals(
            $initialCurrentTemp,
            $this->thermostat->getCurrentTemp(),
            'Current temperature should remain unchanged after invalid input'
        );
    }

    public function testDefaultValuesAreSafe(): void
    {
        $freshThermostat = new Thermostat();

        $this->assertFalse(
            $freshThermostat->isHeaterOn(),
            'Heater should default to OFF (fail-safe)'
        );
        $this->assertEquals(
            20,
            $freshThermostat->getCurrentTemp(),
            'Current temperature should default to safe 20°C'
        );
        $this->assertEquals(
            20,
            $freshThermostat->getDesiredTemp(),
            'Desired temperature should default to safe 20°C'
        );
    }

    public function testExtremeValidTemperaturesWork(): void
    {
        $this->thermostat->setCurrentTemp(-40);
        $this->thermostat->setDesiredTemp(50);
        $this->thermostat->detectDifference();

        $this->assertTrue(
            $this->thermostat->isHeaterOn(),
            'Heater should turn ON for extreme but valid temperature difference'
        );
    }

    public function testHeaterTurnsOffWhenTargetReached(): void
    {
        // Start with heater on
        $this->thermostat->setCurrentTemp(18);
        $this->thermostat->setDesiredTemp(22);
        $this->thermostat->detectDifference();
        $this->assertTrue($this->thermostat->isHeaterOn());

        // Simulate temperature reaching target
        $this->thermostat->setCurrentTemp(22);
        $this->thermostat->detectDifference();

        $this->assertFalse(
            $this->thermostat->isHeaterOn(),
            'Heater should turn OFF when target temperature is reached'
        );
    }
}
