<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Student;
use DateTimeImmutable;
use PDO;

class StudentRepository implements StudentRepositoryInterface
{
    public function __construct(private PDO $db)
    {
    }

    public function findById(int $id): ?Student
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findAll(int $limit = 15, int $offset = 0, string $search = ''): array
    {
        $sql = 'SELECT * FROM students';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE student_name LIKE ?';
            $params[] = "%{$search}%";
        }

        $sql .= ' ORDER BY student_name ASC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $students = [];
        while ($row = $stmt->fetch()) {
            $students[] = $this->hydrate($row);
        }

        return $students;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM students ORDER BY student_name ASC');

        $students = [];
        while ($row = $stmt->fetch()) {
            $students[] = $this->hydrate($row);
        }

        return $students;
    }

    public function count(string $search = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM students';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE student_name LIKE ?';
            $params[] = "%{$search}%";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function save(Student $student): void
    {
        if ($student->id === null) {
            $stmt = $this->db->prepare(
                'INSERT INTO students (student_name, created_at, updated_at) VALUES (?, ?, ?)'
            );
            $stmt->execute([
                $student->studentName,
                $student->createdAt->format('Y-m-d H:i:s'),
                $student->updatedAt->format('Y-m-d H:i:s'),
            ]);
            $student->id = (int)$this->db->lastInsertId();
        } else {
            $stmt = $this->db->prepare(
                'UPDATE students SET student_name = ?, updated_at = ? WHERE id = ?'
            );
            $stmt->execute([
                $student->studentName,
                (new DateTimeImmutable())->format('Y-m-d H:i:s'),
                $student->id,
            ]);
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM students WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function exists(string $studentName, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM students WHERE student_name = ?';
        $params = [$studentName];

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    private function hydrate(array $row): Student
    {
        return new Student(
            (int)$row['id'],
            $row['student_name'],
            new DateTimeImmutable($row['created_at']),
            new DateTimeImmutable($row['updated_at'])
        );
    }
}
