# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a **Behavior-Driven Development (BDD) example project** using PHP 8.4, Composer, and Behat. It demonstrates the Red/Green/Refactor workflow for a Smart Thermostat temperature control system.

## Technology Stack

- **PHP 8.4+** - Primary language
- **Composer** - Dependency management
- **Behat** - BDD testing framework
- **Gherkin** - Human-readable feature specifications
- **PHPUnit** - Unit testing (via Composer)

## Key Commands

### Setup
```bash
composer install
```

### Running Tests
```bash
# Run BDD tests
vendor/bin/behat

# Run unit tests
vendor/bin/phpunit
```

## Project Structure

```
thermostat_temperature_control/
├── composer.json          # Composer dependencies (to be created)
├── behat.yml             # Behat configuration (to be created)
├── docs/
│   └── features/
│       ├── *.feature     # Gherkin behavior specifications
│       └── bootstrap/
│           └── FeatureContext.php  # Behat step definitions
├── src/
│   └── Thermostat.php    # Core implementation
└── tests/
    └── ThermostatTest.php # PHPUnit tests
```

## Development Workflow

This project follows the **Red/Green/Refactor** BDD approach:

1. **Define Behavior** - Write Gherkin features in `docs/features/*.feature`
2. **RED Phase** - Write failing tests in `FeatureContext.php`
3. **GREEN Phase** - Write minimal code in `src/` to pass tests
4. **Refactor** - Improve code without changing behavior

### BDD Implementation Pattern

1. Start with human-readable Gherkin scenarios describing desired behavior
2. Implement step definitions in `docs/features/bootstrap/FeatureContext.php`
3. Run `vendor/bin/behat` to see tests fail (RED)
4. Implement minimal logic in `src/` to make tests pass (GREEN)
5. Refactor for clarity and maintainability

## Core Feature

The main feature is **Smart Thermostat Temperature Control**:
- Detects room temperature difference from desired temperature
- Turns heater on when room is too cold
- Stops heating when desired temperature is reached

See `docs/features/thermostat.feature` for the Gherkin specification.

## Specialist Agents

This project uses **specialist agents** for different phases of the BDD workflow. See `.claude/agents/README.md` for complete documentation.

### Available Agents

| Agent | Model | Use For |
|-------|-------|---------|
| `planner` | Opus 4 | Strategic planning and architecture |
| `feature-writer` | Sonnet 4.5 | Writing Gherkin feature files |
| `test-implementer` | Sonnet 4.5 | Implementing Behat step definitions (RED) |
| `code-implementer` | Sonnet 4.5 | Writing production PHP code (GREEN) |
| `refactor-specialist` | Sonnet 4.5 | Code refactoring and optimization (REFACTOR) |
| `security-auditor` | Sonnet 4.5 | OWASP security compliance review |
| `dependency-manager` | Sonnet 4.5 | Composer and build configuration |

### Recommended Workflow with Agents

For complex features, follow this agent workflow:
1. `@planner` - Create implementation plan
2. `@feature-writer` - Write Gherkin scenarios
3. `@test-implementer` - Implement step definitions (RED phase)
4. `@code-implementer` - Write production code (GREEN phase)
5. `@refactor-specialist` - Refactor and optimize (REFACTOR phase)
6. `@security-auditor` - Security review

**Example:**
```
@planner Please design a frost protection feature for the thermostat
```

## Security Requirements

- Follow **OWASP Top 10** security best practices
- Use **strong typing** (`declare(strict_types=1);`)
- **No mocks or temporary workarounds** in production code
- Production-ready code only
- Use `@security-auditor` before completing features

## Important Notes

- Gherkin features define **what** the system should do (intent), not **how** it works (implementation)
- Step definitions in `FeatureContext.php` bridge Gherkin to executable PHP code
- All production code goes in `src/`, tests in `tests/` and `docs/features/bootstrap/`
- The README provides detailed implementation examples for the thermostat behavior
- Always get approval before implementing code changes
