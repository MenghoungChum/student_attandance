# Student Attendance Tracking System - Agent Documentation

## Project Overview
This is a **Student Attendance Tracking System** built with PHP and MySQL. The system tracks student attendance across different subjects and class schedules.

## Database Schema

### Database Type: MySQL

### Tables

#### 1. `students`
Stores student information.

| Column | Type | Constraints | Default |
|--------|------|-------------|---------|
| `id` | bigint | Primary Key, Auto Increment | - |
| `student_name` | varchar(150) | Not Null | - |
| `created_at` | timestamp | - | `CURRENT_TIMESTAMP` |
| `updated_at` | timestamp | - | `CURRENT_TIMESTAMP` |

#### 2. `subjects`
Stores subject/course information.

| Column | Type | Constraints | Default |
|--------|------|-------------|---------|
| `id` | bigint | Primary Key, Auto Increment | - |
| `subject_name` | varchar(150) | Not Null | - |
| `subject_code` | varchar(30) | Unique | - |

#### 3. `class_schedules`
Defines when and where classes occur.

| Column | Type | Constraints | Default |
|--------|------|-------------|---------|
| `id` | bigint | Primary Key, Auto Increment | - |
| `subject_id` | bigint | Not Null, Foreign Key → subjects.id | - |
| `day_of_week` | varchar(10) | Not Null | - |
| `start_time` | time | Not Null | - |
| `end_time` | time | Not Null | - |
| `room` | varchar(50) | - | - |

**Valid day_of_week values:** Monday, Tuesday, Wednesday, Thursday, Friday, Saturday, Sunday

#### 4. `attendance_sessions`
Represents a specific class session on a specific date.

| Column | Type | Constraints | Default |
|--------|------|-------------|---------|
| `id` | bigint | Primary Key, Auto Increment | - |
| `schedule_id` | bigint | Not Null, Foreign Key → class_schedules.id | - |
| `attendance_date` | date | Not Null | - |
| `created_at` | timestamp | - | `CURRENT_TIMESTAMP` |

**Unique Index:** `(schedule_id, attendance_date)` - ensures one session per schedule per date

#### 5. `attendance_records`
Stores individual student attendance for each session.

| Column | Type | Constraints | Default |
|--------|------|-------------|---------|
| `id` | bigint | Primary Key, Auto Increment | - |
| `session_id` | bigint | Not Null, Foreign Key → attendance_sessions.id | - |
| `student_id` | bigint | Not Null, Foreign Key → students.id | - |
| `status` | varchar(20) | Not Null | - |
| `created_at` | timestamp | - | `CURRENT_TIMESTAMP` |
| `updated_at` | timestamp | - | `CURRENT_TIMESTAMP` |

**Valid status values:** `present`, `absent`, `permission`

**Unique Index:** `(session_id, student_id)` - ensures one record per student per session

### Relationships (Foreign Keys)

```
subjects.id ← class_schedules.subject_id
class_schedules.id ← attendance_sessions.schedule_id
attendance_sessions.id ← attendance_records.session_id
students.id ← attendance_records.student_id
```

## Data Flow

1. **Subjects** are created (e.g., "Mathematics", "MATH101")
2. **Class Schedules** are defined for each subject (day, time, room)
3. **Attendance Sessions** are created for specific dates based on schedules
4. **Students** are registered in the system
5. **Attendance Records** are recorded for each student in each session

## Common Queries

### Get all students with their attendance for a specific session
```sql
SELECT s.student_name, ar.status
FROM students s
LEFT JOIN attendance_records ar ON s.id = ar.student_id AND ar.session_id = ?
```

### Get attendance summary for a student across all sessions
```sql
SELECT sub.subject_name, COUNT(ar.id) as total_sessions,
       SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) as present_count,
       SUM(CASE WHEN ar.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
       SUM(CASE WHEN ar.status = 'permission' THEN 1 ELSE 0 END) as permission_count
FROM attendance_records ar
JOIN attendance_sessions ass ON ar.session_id = ass.id
JOIN class_schedules cs ON ass.schedule_id = cs.id
JOIN subjects sub ON cs.subject_id = sub.id
WHERE ar.student_id = ?
GROUP BY sub.id
```

### Get upcoming sessions for a specific date
```sql
SELECT cs.*, sub.subject_name, sub.subject_code
FROM class_schedules cs
JOIN subjects sub ON cs.subject_id = sub.id
WHERE cs.day_of_week = DAYNAME(?)
AND NOT EXISTS (
    SELECT 1 FROM attendance_sessions ass 
    WHERE ass.schedule_id = cs.id AND ass.attendance_date = ?
)
```

## Development Notes

- The project is currently in early stages (only index.php exists)
- PHP is the backend language
- MySQL is the database
- No framework detected (plain PHP)
- Consider using prepared statements for all database queries to prevent SQL injection
- Timestamps use MySQL's `CURRENT_TIMESTAMP` for automatic management

## Recommended Next Steps

1. Create database connection utility (PDO recommended)
2. Build CRUD operations for each entity
3. Create attendance marking interface
4. Add authentication/authorization
5. Build reporting/dashboard features

