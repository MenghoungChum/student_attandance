# PHP Native Senior Developer Skill

## Description
Expert-level PHP development without frameworks. Focus on clean architecture, security, and performance using native PHP 8.2+ features.

## Core Principles

### Architecture
- **Layered Architecture**: Controllers → Services → Repositories → Models
- **Dependency Injection**: Constructor injection, no service locators
- **Single Responsibility**: Each class has one reason to change
- **Interface Segregation**: Small, focused interfaces

### Code Style
- **PSR-12** coding standard
- **Strict types**: `declare(strict_types=1)` on all files
- **Type hints**: Full scalar/return types, PHP 8.1+ union types
- **Attributes**: Use PHP 8 attributes over annotations
- **Enums**: Backed enums for status/type values

### Security
- **Prepared statements only** - never concatenate SQL
- **CSRF tokens** on all state-changing forms
- **XSS protection**: `htmlspecialchars()` on all output
- **Password hashing**: `password_hash()` / `password_verify()`
- **Input validation**: Whitelist validation, never blacklist

### Database
- **PDO only** - no raw mysqli
- **Transactions** for multi-table operations
- **Repository pattern** - encapsulate all SQL
- **Migrations** - version-controlled schema changes

### Error Handling
- **Custom exceptions** per domain
- **Global exception handler** - log + user-friendly response
- **No silent failures** - always log errors

## Project Structure Conventions

```
app/
├── config/          # Configuration files
├── controllers/     # HTTP request handlers
├── models/          # Domain entities (data + behavior)
├── repositories/    # Data access layer
├── services/        # Business logic
├── middleware/      # Request/response middleware
├── helpers/         # Pure utility functions
└── enums/           # Backed enums
```

## Naming Conventions

| Type | Convention | Example |
|------|------------|---------|
| Classes | PascalCase | `StudentService` |
| Methods | camelCase | `getById()` |
| Properties | camelCase | `$studentName` |
| Constants | UPPER_SNAKE | `MAX_RETRIES` |
| Interfaces | PascalCase + Interface | `StudentRepositoryInterface` |
| Traits | PascalCase + Trait | `TimestampableTrait` |
| Enums | PascalCase | `AttendanceStatus` |

## Required Patterns

### Controller
```php
class StudentController
{
    public function __construct(private StudentService $service) {}
    
    public function index(): void { /* ... */ }
    public function store(): void { /* ... */ }
}
```

### Service
```php
class StudentService
{
    public function __construct(
        private StudentRepositoryInterface $repo,
        private ValidationHelper $validator
    ) {}
    
    public function create(array $data): Student { /* ... */ }
}
```

### Repository
```php
interface StudentRepositoryInterface
{
    public function findById(int $id): ?Student;
    public function save(Student $student): void;
}
```

### Model (Entity)
```php
class Student
{
    public function __construct(
        public readonly int $id,
        public string $name,
        public \DateTimeImmutable $createdAt
    ) {}
    
    public function updateName(string $name): void { $this->name = $name; }
}
```

## Prohibited Patterns
- ❌ Global `$_GET`, `$_POST`, `$_SESSION` in models/services
- ❌ `include`/`require` for logic (use autoloader)
- ❌ Static methods for business logic
- ❌ Direct SQL in controllers/services
- ❌ `echo`/`print` outside views
- ❌ `die()`/`exit()` in application code

## Testing
- Unit tests for services/repositories
- Integration tests for controllers
- PHPUnit with `--testdox` output
- Minimum 80% coverage on business logic


---
name: php-native-senior-developer
description: >
  Senior PHP Native development skill for building,
  debugging, testing, reviewing, and securing PHP Native
  MVC applications using MySQL and PDO. Use for all
  development tasks in the Student Attendance System.
---
