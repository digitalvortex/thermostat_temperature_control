# BDD Specialist Agents

This directory contains specialist agents for the BDD (Behavior-Driven Development) workflow using PHP 8.4, Behat, and Gherkin.

## Agent Overview

Each agent is designed for a specific phase of the BDD Red/Green/Refactor cycle:

| Agent | Model | Purpose | Phase |
|-------|-------|---------|-------|
| **planner** | Opus 4 | Strategic planning and architecture | Planning |
| **feature-writer** | Sonnet 4.5 | Writing Gherkin feature files | Design |
| **test-implementer** | Sonnet 4.5 | Implementing Behat step definitions | RED |
| **code-implementer** | Sonnet 4.5 | Writing production PHP code | GREEN |
| **refactor-specialist** | Sonnet 4.5 | Code refactoring and optimization | REFACTOR |
| **security-auditor** | Sonnet 4.5 | OWASP security compliance review | Review |
| **dependency-manager** | Sonnet 4.5 | Composer and build configuration | Setup |

## Workflow

### 1. Planning Phase (Use: `planner`)
Start with the **planner** agent to:
- Understand requirements and design Gherkin scenarios
- Plan test coverage and architecture
- Create implementation roadmap
- Identify security requirements
- Break down work for other specialist agents

**Example:**
```
@planner Please plan the implementation for a thermostat safety shutoff feature that prevents overheating
```

### 2. Feature Writing (Use: `feature-writer`)
Use the **feature-writer** agent to:
- Write clear, human-readable Gherkin features
- Create comprehensive scenarios (happy path, edge cases, errors)
- Document behavior in `docs/features/*.feature`

**Example:**
```
@feature-writer Write a Gherkin feature for the safety shutoff based on the plan
```

### 3. RED Phase (Use: `test-implementer`)
Use the **test-implementer** agent to:
- Implement Behat step definitions in `FeatureContext.php`
- Write tests that fail initially
- Verify you're in RED phase by running tests

**Example:**
```
@test-implementer Implement the step definitions for the safety shutoff feature
```

### 4. GREEN Phase (Use: `code-implementer`)
Use the **code-implementer** agent to:
- Write minimal production code to pass tests
- Follow OWASP security practices
- Use PHP 8.4 features and strong typing
- Get all tests passing

**Example:**
```
@code-implementer Implement the safety shutoff logic in src/Thermostat.php
```

### 5. REFACTOR Phase (Use: `refactor-specialist`)
Use the **refactor-specialist** agent to:
- Improve code quality without changing behavior
- Apply design patterns
- Enhance security and performance
- Ensure tests still pass

**Example:**
```
@refactor-specialist Refactor the Thermostat class to use a strategy pattern for heating control
```

### 6. Security Review (Use: `security-auditor`)
Use the **security-auditor** agent to:
- Review code for OWASP Top 10 vulnerabilities
- Check security best practices
- Identify and recommend fixes for security issues

**Example:**
```
@security-auditor Perform a security audit of the entire Thermostat implementation
```

### 7. Setup & Dependencies (Use: `dependency-manager`)
Use the **dependency-manager** agent to:
- Configure composer.json
- Set up behat.yml and phpunit.xml
- Manage dependencies
- Run security audits on packages

**Example:**
```
@dependency-manager Set up the complete Composer configuration with Behat and PHPUnit
```

## Orchestrator-Workers Pattern

For complex features, use the **planner** as an orchestrator:

1. **Planner** analyzes the requirement and creates a plan
2. **Planner** delegates to specialist agents:
   - `@feature-writer` for Gherkin scenarios
   - `@test-implementer` for step definitions
   - `@code-implementer` for production code
   - `@refactor-specialist` for code improvements
   - `@security-auditor` for security review

**Example:**
```
@planner Implement a complete multi-zone thermostat system with the following requirements:
- Support multiple temperature zones
- Individual zone control
- Master override capability
- Energy efficiency mode
- Safety limits

Please create a plan and delegate to the appropriate specialist agents.
```

## Best Practices

### 1. Always Start with Planning
Use `@planner` for any non-trivial feature to get a structured approach before implementation.

### 2. Follow the BDD Cycle
Maintain the Red → Green → Refactor workflow:
- RED: Tests fail (expected)
- GREEN: Tests pass (minimal implementation)
- REFACTOR: Improve code (tests still pass)

### 3. Security First
- Run `@security-auditor` before considering a feature complete
- Follow OWASP guidelines throughout development
- No mocks or temporary workarounds in production code

### 4. Verify at Each Step
- Run `vendor/bin/behat` after test implementation (should fail)
- Run `vendor/bin/behat` after code implementation (should pass)
- Run `vendor/bin/behat` after refactoring (should still pass)

### 5. Use Parallel Agents for Independent Tasks
When features are independent, invoke multiple agents in parallel:
```
@feature-writer Write zone control feature
@feature-writer Write energy mode feature
```

### 6. Use Sequential Agents for Dependent Tasks
When tasks depend on each other, work sequentially:
```
@planner → @feature-writer → @test-implementer → @code-implementer → @refactor-specialist → @security-auditor
```

## Agent Invocation

### In Chat
```
@<agent-name> <your request>
```

### In Claude Code
Agents are automatically available and can be referenced with the `@` symbol.

## Model Selection Rationale

- **Opus** for `planner`: Strategic thinking, complex analysis, architectural decisions
- **Sonnet** for implementation agents: Fast, efficient, excellent code generation

## Customization

Each agent can be customized by editing its `.md` file in this directory. Modify:
- `model`: Change the Claude model version
- `description`: Update the agent's purpose
- Instructions: Add project-specific guidelines

## Examples

### Complete Feature Development
```
1. @planner Design a complete frost protection feature
2. @feature-writer Create Gherkin scenarios for frost protection
3. @test-implementer Write step definitions
4. @code-implementer Implement the frost protection logic
5. @security-auditor Review for security issues
6. @refactor-specialist Optimize the implementation
```

### Quick Security Review
```
@security-auditor Review all files in src/ for OWASP compliance
```

### Dependency Update
```
@dependency-manager Update all dependencies and check for security vulnerabilities
```

## Troubleshooting

**Agent not found**: Ensure the agent file exists in `.claude/agents/` and has proper frontmatter.

**Wrong model used**: Check the `model:` field in the agent's frontmatter.

**Unclear instructions**: Agent descriptions should be specific. Edit the agent file to add more context.

## References

- [Building Effective Agents](https://www.anthropic.com/engineering/building-effective-agents)
- [Claude Code Best Practices](https://www.anthropic.com/engineering/claude-code-best-practices)
- [Writing Tools for Agents](https://www.anthropic.com/engineering/writing-tools-for-agents)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Behat Documentation](https://docs.behat.org/)
- [PHP 8.4 Documentation](https://www.php.net/releases/8.4/)
