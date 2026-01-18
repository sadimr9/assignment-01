<?php

class StudentManager
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;

        // Ensure JSON file exists
        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([], JSON_PRETTY_PRINT));
        }
    }

    /**
     * getAllStudents()
     * ----------------
     * Purpose: Read and return all students from JSON file
     */
    public function getAllStudents(): array
    {
        $json = file_get_contents($this->filePath);
        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    /**
     * getStudentById($id)
     * ------------------
     * Purpose: Find a single student by ID
     */
    public function getStudentById(int $id): ?array
    {
        foreach ($this->getAllStudents() as $student) {
            if ((int)$student['id'] === $id) {
                return $student;
            }
        }
        return null;
    }

    /**
     * getNextId()
     * ----------
     * Purpose: Generate next available student ID
     */
    public function getNextId(): int
    {
        $students = $this->getAllStudents();

        if (empty($students)) {
            return 1;
        }

        $ids = array_column($students, 'id');
        return max($ids) + 1;
    }

    /**
     * create($data)
     * -------------
     * Purpose: Add a new student
     */
    public function create(array $data): bool
    {
        $students = $this->getAllStudents();
        $students[] = $data;

        return file_put_contents(
            $this->filePath,
            json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        ) !== false;
    }

    /**
     * update($id, $data)
     * ------------------
     * Purpose: Update existing student
     */
    public function update(int $id, array $data): bool
    {
        $students = $this->getAllStudents();
        $updated = false;

        foreach ($students as &$student) {
            if ((int)$student['id'] === $id) {
                $student = array_merge($student, $data);
                $updated = true;
                break;
            }
        }

        if (!$updated) return false;

        return file_put_contents(
            $this->filePath,
            json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        ) !== false;
    }

    /**
     * delete($id)
     * -----------
     * Purpose: Remove a student permanently
     */
    public function delete(int $id): bool
    {
        $students = $this->getAllStudents();
        $uploadDir = dirname($this->filePath) . "/../uploads/"; // path to uploads folder

        $foundImage = null;
        $found = false;

        foreach ($students as $index => $student) {
            if ((int)$student['id'] === $id) {
                // Remember the image filename before removing student
                $foundImage = $student['image'] ?? null;
                unset($students[$index]);
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        // Reindex array after deletion
        $students = array_values($students);

        // Save updated JSON
        $saved = file_put_contents(
            $this->filePath,
            json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        ) !== false;

        // Delete associated image file (if it exists and is NOT the default)
        if ($saved && $foundImage && $foundImage !== "profile_default.png") {
            $imagePath = $uploadDir . $foundImage;

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        return $saved;
    }

}
