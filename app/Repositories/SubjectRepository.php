<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Subject;
use DateTimeImmutable;
use PDO;

class SubjectRepository implements SubjectRepositoryInterface
{
    public function __construct(private PDO $db)
    {
    }

    public function findById(int $id): ?Subject
    {
        $stmt = $this->db->prepare('SELECT * FROM subjects WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findAll(int $limit = 15, int $offset = 0, string $search = ''): array
    {
        $sql = 'SELECT * FROM subjects';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE subject_name LIKE ? OR subject_code LIKE ?';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= ' ORDER BY subject_name ASC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $subjects = [];
        while ($row = $stmt->fetch()) {
            $subjects[] = $this->hydrate($row);
        }

        return $subjects;
    }

    public function count(string $search = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM subjects';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE subject_name LIKE ? OR subject_code LIKE ?';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM subjects ORDER BY subject_name ASC');
        $subjects = [];
        while ($row = $stmt->fetch()) {
            $subjects[] = $this->hydrate($row);
        }
        return $subjects;
    }

    public function save(Subject $subject): void
    {
        if ($subject->id === null) {
            $stmt = $this->db->prepare(
                'INSERT INTO subjects (subject_name, subject_code, created_at, updated_at) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([
                $subject->subjectName,
                $subject->subjectCode,
                $subject->createdAt->format('Y-m-d H:i:s'),
                $subject->updatedAt->format('Y-m-d H:i:s'),
            ]);
            $subject->id = (int)$this->db->lastInsertId();
        } else {
            $stmt = $this->db->prepare(
                'UPDATE subjects SET subject_name = ?, subject_code = ?, updated_at = ? WHERE id = ?'
            );
            $stmt->execute([
                $subject->subjectName,
                $subject->subjectCode,
                (new DateTimeImmutable())->format('Y-m-d H:i:s'),
                $subject->id,
            ]);
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM subjects WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function exists(string $subjectCode, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM subjects WHERE subject_code = ?';
        $params = [$subjectCode];

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    public function existsByName(string $subjectName, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM subjects WHERE subject_name = ?';
        $params = [$subjectName];

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    private function hydrate(array $row): Subject
    {
        return new Subject(
            (int)$row['id'],
            $row['subject_name'],
            $row['subject_code'],
            new DateTimeImmutable($row['created_at']),
            new DateTimeImmutable($row['updated_at'])
        );
    }
}
