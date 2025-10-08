<?php

declare(strict_types=1);

use Behat\Behat\Context\Context;
use PHPUnit\Framework\Assert;
use App\Thermostat;
use App\Exception\InvalidTemperatureException;

require_once __DIR__ . '/../../../vendor/autoload.php';

/**
 * Behat context class for Smart Thermostat feature testing
 *
 * Maps Gherkin steps to PHP assertions and test code
 */
class FeatureContext implements Context
{
    private ?Thermostat $thermostat = null;
    private ?\Exception $lastException = null;

    /**
     * @Given the current room temperature is :temp degrees Celsius
     */
    public function theCurrentRoomTemperatureIs(int $temp): void
    {
        if ($this->thermostat === null) {
            $this->thermostat = new Thermostat();
        }
        $this->thermostat->setCurrentTemp($temp);
    }

    /**
     * @Given the desired temperature is set to :temp degrees Celsius
     */
    public function theDesiredTemperatureIsSetTo(int $temp): void
    {
        if ($this->thermostat === null) {
            $this->thermostat = new Thermostat();
        }
        $this->thermostat->setDesiredTemp($temp);
    }

    /**
     * @Given the thermostat is initialized
     */
    public function theThermostatIsInitialized(): void
    {
        $this->thermostat = new Thermostat();
        $this->lastException = null;
    }

    /**
     * @When the thermostat detects the difference
     */
    public function theThermostatDetectsTheDifference(): void
    {
        $this->thermostat->detectDifference();
    }

    /**
     * @When I set an invalid temperature of :temp degrees Celsius
     */
    public function iSetAnInvalidTemperatureOf(int $temp): void
    {
        try {
            $this->thermostat->setCurrentTemp($temp);
            $this->lastException = null;
        } catch (InvalidTemperatureException $e) {
            $this->lastException = $e;
        }
    }

    /**
     * @Then it should turn on the heater
     */
    public function itShouldTurnOnTheHeater(): void
    {
        Assert::assertTrue(
            $this->thermostat->isHeaterOn(),
            'Expected heater to be ON, but it is OFF'
        );
    }

    /**
     * @Then it should stop heating once the temperature reaches :temp degrees
     */
    public function itShouldStopHeatingOnceTheTemperatureReaches(int $temp): void
    {
        $this->thermostat->setCurrentTemp($temp);
        $this->thermostat->detectDifference();
        Assert::assertFalse(
            $this->thermostat->isHeaterOn(),
            'Expected heater to be OFF once target temperature reached, but it is ON'
        );
    }

    /**
     * @Then the heater should remain off
     */
    public function theHeaterShouldRemainOff(): void
    {
        Assert::assertFalse(
            $this->thermostat->isHeaterOn(),
            'Expected heater to remain OFF, but it is ON'
        );
    }

    /**
     * @Then the system should reject the temperature
     */
    public function theSystemShouldRejectTheTemperature(): void
    {
        Assert::assertInstanceOf(
            InvalidTemperatureException::class,
            $this->lastException,
            'Expected InvalidTemperatureException to be thrown, but it was not'
        );
    }

    /**
     * @Then the heater state should remain unchanged
     */
    public function theHeaterStateShouldRemainUnchanged(): void
    {
        // Verify heater is in default OFF state (fail-safe default)
        Assert::assertFalse(
            $this->thermostat->isHeaterOn(),
            'Expected heater to remain in default OFF state after invalid input'
        );
    }
}
