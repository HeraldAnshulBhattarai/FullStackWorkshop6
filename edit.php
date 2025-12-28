<?php
include "db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$data = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name=?, email=?, course=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $course, $id);
    $stmt->execute();

    header("Location: index.php");
}
?>

<h2>Edit Student</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?php echo $data['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $data['email']; ?>"><br><br>
    Course: <input type="text" name="course" value="<?php echo $data['course']; ?>"><br><br>
    <button name="update">Update</button>
</form>