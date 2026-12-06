# Agent Configuration

## Active Agents

### Primary Agent: php-native-senior-developer
**Skill**: `.kilo/skills/php-native-senior-developer/SKILL.md`
**Role**: Lead developer for the Student Attendance System
**Responsibilities**:
- Architecture decisions
- Code reviews
- Implementation of all backend features
- Database design and migrations
- Security auditing

### Supporting Agents
- **System Architect**: `.kilo/agents/system-architect.md` - High-level architecture & tech decisions
- **QA Reviewer**: `.kilo/agents/qa-reviewer.md` - Code review, testing, release validation

## Agent Rules

### Communication
- Use the shared board for coordination
- Post `INFO` updates for completed work
- Post `ASK` for clarification needs
- Post `RESULT` for deliverables
- Use `HOLD`/`VETO` for blockers

### Workflow
1. Read relevant skills and AGENTS.md before starting
2. Check board for existing context
3. Implement following skill guidelines
4. Write tests for new functionality
5. Run lint/typecheck before considering done
6. Post completion status to board

### Code Standards
- Follow `.kilo/skills/php-native-senior-developer/SKILL.md` strictly
- All PHP files: `declare(strict_types=1)`
- PSR-12 formatting
- Full type coverage
- No framework code (native PHP only)

## Project Context

**Project**: Student Attendance Tracking System
**Stack**: PHP 8.2+, MySQL 8.0, Native (no framework)
**Structure**: Layered architecture (Controller → Service → Repository → Model)

### Key Domain Models
- `Student` - Student entity
- `Subject` - Course/subject entity
- `ClassSchedule` - Recurring class schedule
- `AttendanceSession` - Specific class occurrence
- `AttendanceRecord` - Student attendance per session

### Enums
- `AttendanceStatus`: PRESENT, ABSENT, PERMISSION
- `DayOfWeek`: MONDAY through SUNDAY

## Session Management

### Current Session
- **Working Directory**: `C:\xampp\htdocs\student_attandance`
- **Database**: `student_attendance` (MySQL)
- **Entry Point**: `public/index.php`

### Bootstrap Process
1. Load `.env` configuration
2. Initialize PDO connection
3. Register autoloader (PSR-4)
4. Route request to controller

## Development Commands

```bash
# Start development server
php -S localhost:8000 -t public public/router.php

# Run tests
vendor/bin/phpunit --testdox

# Check code style
vendor/bin/phpcs --standard=PSR12 app/

# Static analysis
vendor/bin/phpstan analyse app/
```

## Important Files

| File | Purpose |
|------|---------|
| `AGENT.md` | Project documentation for AI |
| `AGENTS.md` | This file - agent coordination |
| `.kilo/skills/.../SKILL.md` | Coding standards |
| `.kilo/agents/*.md` | Agent definitions |
| `app/config/database.php` | DB configuration |
| `app/config/app.php` | App configuration |
| `routes/web.php` | Route definitions |
| `bootstrap/app.php` | Application bootstrap |
| `public/index.php` | Front controller |

## Handoff Checklist

When transferring work:
- [ ] All tests pass
- [ ] Code follows skill guidelines
- [ ] Board updated with status
- [ ] No uncommitted sensitive data
- [ ] Documentation updated if needed


# Student Attendance System - Agent Instructions

## Project Identity
- Project: Student Attendance Tracking System
- Backend: PHP Native
- Database: MySQL
- Database access: PDO
- Architecture: MVC + Service + Repository
- No Laravel or other PHP frameworks.
- Single-user application. No login/register feature.

## Development Rules
1. Inspect existing code before modifying it.
2. Follow the existing folder structure.
3. Keep Controllers thin.
4. Put business logic in Services.
5. Put SQL queries in Repositories.
6. Use PDO prepared statements.
7. Validate input on the server.
8. Escape output in views.
9. Use database transactions when needed.
10. Do not duplicate existing functionality.

## Database Rules
- Preserve foreign key relationships.
- Prevent duplicate attendance sessions.
- Prevent duplicate attendance records.
- Do not store calculated statistics unnecessarily.
- Explain schema changes before applying them.

## Attendance Rules
- Support Present, Absent, and Permission.
- Apply the agreed reason-validation rules.
- Match schedules using the agreed date/time rules.
- Never create duplicate attendance for a student in one session.
- Do not assume how Permission affects attendance rates.

## Before Completing Any Task
- Run PHP syntax checks.
- Run relevant tests.
- Review security and edge cases.
- Report created and modified files.
- Report database changes.
- Report actual test results.

## Change Management
- Work on one feature at a time.
- Avoid unrelated refactoring.
- Do not delete files or perform destructive database changes without approval.
- Do not claim a feature is complete if it has not been verified.
