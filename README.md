Here’s a clear and complete README.md for your PHP 8.4 Composer app demonstrating Behavior-Driven Development (BDD) using Gherkin, Behat, and the RED/GREEN workflow for the Smart Thermostat example:

⸻


# Smart Thermostat BDD Example (PHP 8.4 + Composer + Behat)

This is a simple Behavior-Driven Development (BDD) example using **PHP 8.4**, **Composer**, and **Behat**.

It demonstrates how to translate human-readable **Gherkin** feature descriptions into **automated tests** — following the **Red/Green/Refactor** development cycle.

---

## 🧭 Overview

We start with a simple behavior description written in **Gherkin**:

```gherkin
Feature: Smart thermostat temperature control
  Scenario: Maintain desired room temperature
    Given the current room temperature is 18 degrees Celsius
    And the desired temperature is set to 22 degrees Celsius
    When the thermostat detects the difference
    Then it should turn on the heater
    And it should stop heating once the temperature reaches 22 degrees

This is not code, but a story of how the system should behave.
Our goal is to make this story executable through BDD tests.

⸻

⚙️ Setup

1. Prerequisites
	•	PHP 8.4+
	•	Composer
	•	PHPUnit (via Composer)
	•	Behat (BDD framework for PHP)

2. Install Dependencies

composer install

3. Project Structure

smart-thermostat-bdd/
├── composer.json
├── behat.yml
├── docs/
│   └── features/
│       ├── thermostat.feature
│       └── bootstrap/
│           └── FeatureContext.php
├── src/
│   └── Thermostat.php
├── tests/
│   └── ThermostatTest.php
└── README.md

⸻

🧩 Step 1: Define the Behavior (Gherkin)

File: features/thermostat.feature

Feature: Smart thermostat temperature control
  Scenario: Maintain desired room temperature
    Given the current room temperature is 18 degrees Celsius
    And the desired temperature is set to 22 degrees Celsius
    When the thermostat detects the difference
    Then it should turn on the heater
    And it should stop heating once the temperature reaches 22 degrees

This defines the intent — what should happen, not how.

⸻

🧪 Step 2: Write the Test (RED Phase)

File: features/bootstrap/FeatureContext.php

<?php

use Behat\Behat\Context\Context;
use PHPUnit\Framework\Assert;

require_once __DIR__ . '/../../src/Thermostat.php';

class FeatureContext implements Context
{
    private $thermostat;

    /** @Given the current room temperature is :temp degrees Celsius */
    public function theCurrentRoomTemperatureIs($temp)
    {
        $this->thermostat = new Thermostat();
        $this->thermostat->setCurrentTemp((int)$temp);
    }

    /** @Given the desired temperature is set to :temp degrees Celsius */
    public function theDesiredTemperatureIsSetTo($temp)
    {
        $this->thermostat->setDesiredTemp((int)$temp);
    }

    /** @When the thermostat detects the difference */
    public function theThermostatDetectsTheDifference()
    {
        $this->thermostat->detectDifference();
    }

    /** @Then it should turn on the heater */
    public function itShouldTurnOnTheHeater()
    {
        Assert::assertTrue($this->thermostat->isHeaterOn());
    }

    /** @Then it should stop heating once the temperature reaches :temp degrees */
    public function itShouldStopHeatingOnceTheTemperatureReaches($temp)
    {
        $this->thermostat->setCurrentTemp((int)$temp);
        $this->thermostat->detectDifference();
        Assert::assertFalse($this->thermostat->isHeaterOn());
    }
}

Running Behat at this point will fail — RED phase — because no logic exists yet.

⸻

✅ Step 3: Write the Minimal Code (GREEN Phase)

File: src/Thermostat.php

<?php

class Thermostat
{
    private int $currentTemp = 0;
    private int $desiredTemp = 0;
    private bool $heaterOn = false;

    public function setCurrentTemp(int $temp): void
    {
        $this->currentTemp = $temp;
    }

    public function setDesiredTemp(int $temp): void
    {
        $this->desiredTemp = $temp;
    }

    public function detectDifference(): void
    {
        $this->heaterOn = $this->currentTemp < $this->desiredTemp;
    }

    public function isHeaterOn(): bool
    {
        return $this->heaterOn;
    }
}

Now rerun Behat:

vendor/bin/behat

All tests should now pass — GREEN phase.

⸻

♻️ Step 4: Refactor (Optional)

Refactor your code for clarity, naming, or structure — but don’t change behavior.
You can add more scenarios later (e.g., cooling, fan control, or safety shutoff).

⸻

🧠 Key Principles
	•	Gherkin = shared understanding
The feature file explains intent in plain English.
	•	BDD = conversation before code
Tests are human-readable first, executable second.
	•	Red/Green/Refactor ensures alignment
Write failing tests (Red), make them pass (Green), then refine.

⸻

🚀 Run Tests

vendor/bin/behat

To run unit tests (if included):

vendor/bin/phpunit


⸻

📘 References
	•	Behat Documentation
	•	PHPUnit Documentation
	•	Composer

⸻

🧩 License

MIT License © 2025
Example project for educational purposes.
