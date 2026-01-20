<?php
require_once __DIR__ . '/../../db.php';

class Student {

    public static function all() {
        global $conn;
        return $conn->query("SELECT * FROM students ORDER BY id DESC");
    }

    public static function find($id) {
        global $conn;
        return $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
    }

    public static function create($name, $email, $course) {
        global $conn;
        $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $course);
        return $stmt->execute();
    }

    public static function update($id, $name, $email, $course) {
        global $conn;
        $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $course, $id);
        return $stmt->execute();
    }

    public static function delete($id) {
        global $conn;
        return $conn->query("DELETE FROM students WHERE id=$id");
    }
}
