Feature: Smart thermostat temperature control
  As a homeowner
  I want the thermostat to automatically control heating
  So that my room maintains a comfortable temperature

  Scenario: Maintain desired room temperature
    Given the current room temperature is 18 degrees Celsius
    And the desired temperature is set to 22 degrees Celsius
    When the thermostat detects the difference
    Then it should turn on the heater
    And it should stop heating once the temperature reaches 22 degrees

  Scenario: Room already at target temperature
    Given the current room temperature is 22 degrees Celsius
    And the desired temperature is set to 22 degrees Celsius
    When the thermostat detects the difference
    Then the heater should remain off

  Scenario: Room warmer than desired
    Given the current room temperature is 25 degrees Celsius
    And the desired temperature is set to 22 degrees Celsius
    When the thermostat detects the difference
    Then the heater should remain off

  Scenario: Invalid temperature input rejected
    Given the thermostat is initialized
    When I set an invalid temperature of 150 degrees Celsius
    Then the system should reject the temperature
    And the heater state should remain unchanged

  Scenario: Extreme but valid temperatures
    Given the current room temperature is -40 degrees Celsius
    And the desired temperature is set to 50 degrees Celsius
    When the thermostat detects the difference
    Then it should turn on the heater

  Scenario: Boundary condition - minimum temperature
    Given the current room temperature is -50 degrees Celsius
    And the desired temperature is set to 20 degrees Celsius
    When the thermostat detects the difference
    Then it should turn on the heater

  Scenario: Boundary condition - maximum temperature
    Given the current room temperature is 95 degrees Celsius
    And the desired temperature is set to 100 degrees Celsius
    When the thermostat detects the difference
    Then it should turn on the heater

  Scenario: Beyond boundary temperature rejected
    Given the thermostat is initialized
    When I set an invalid temperature of -60 degrees Celsius
    Then the system should reject the temperature
    And the heater state should remain unchanged
