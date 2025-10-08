<?php

declare(strict_types=1);

namespace App;

use App\Exception\InvalidTemperatureException;

/**
 * Smart Thermostat Temperature Control System
 *
 * Implements automatic heating control based on temperature differential.
 * Follows OWASP security best practices with strict input validation
 * and fail-safe defaults.
 */
class Thermostat
{
    /**
     * Minimum safe temperature in degrees Celsius
     */
    private const MIN_TEMP = -50;

    /**
     * Maximum safe temperature in degrees Celsius
     */
    private const MAX_TEMP = 100;

    /**
     * Current room temperature in degrees Celsius
     * Default: 20°C (safe room temperature)
     */
    private int $currentTemp = 20;

    /**
     * Desired target temperature in degrees Celsius
     * Default: 20°C (safe room temperature)
     */
    private int $desiredTemp = 20;

    /**
     * Heater state
     * Default: false (fail-safe: heater OFF)
     */
    private bool $heaterOn = false;

    /**
     * Set the current room temperature
     *
     * @param int $temp Temperature in degrees Celsius
     * @throws InvalidTemperatureException if temperature is out of safe range
     */
    public function setCurrentTemp(int $temp): void
    {
        $this->validateTemperature($temp);
        $this->currentTemp = $temp;
    }

    /**
     * Set the desired target temperature
     *
     * @param int $temp Temperature in degrees Celsius
     * @throws InvalidTemperatureException if temperature is out of safe range
     */
    public function setDesiredTemp(int $temp): void
    {
        $this->validateTemperature($temp);
        $this->desiredTemp = $temp;
    }

    /**
     * Detect temperature difference and control heater
     *
     * Heater turns ON when current temperature is below desired temperature.
     * Heater turns OFF when current temperature reaches or exceeds desired temperature.
     */
    public function detectDifference(): void
    {
        $this->heaterOn = $this->currentTemp < $this->desiredTemp;
    }

    /**
     * Check if heater is currently on
     *
     * @return bool True if heater is on, false otherwise
     */
    public function isHeaterOn(): bool
    {
        return $this->heaterOn;
    }

    /**
     * Get current room temperature
     *
     * @return int Current temperature in degrees Celsius
     */
    public function getCurrentTemp(): int
    {
        return $this->currentTemp;
    }

    /**
     * Get desired target temperature
     *
     * @return int Desired temperature in degrees Celsius
     */
    public function getDesiredTemp(): int
    {
        return $this->desiredTemp;
    }

    /**
     * Validate temperature is within safe operating range
     *
     * @param int $temp Temperature to validate
     * @throws InvalidTemperatureException if temperature is out of range
     */
    private function validateTemperature(int $temp): void
    {
        if ($temp < self::MIN_TEMP || $temp > self::MAX_TEMP) {
            throw new InvalidTemperatureException(
                sprintf(
                    'Temperature must be between %d and %d degrees Celsius',
                    self::MIN_TEMP,
                    self::MAX_TEMP
                )
            );
        }
    }
}
