<?php

$host = "localhost";
$user = "np03cs4s250030";
$pass = "yKgvcrvNrL";
$db   = "np03cs4s250030";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table if not exists
    $conn->exec("
        CREATE TABLE IF NOT EXISTS students(
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100),
            email VARCHAR(100),
            course VARCHAR(100)
        )
    ");
} 
catch(PDOException $e){
    die("Database Connection Failed: " . $e->getMessage());
}

// ADD STUDENT

if(isset($_POST["add"])){
    $sql = "INSERT INTO students (name,email,course) VALUES (?,?,?)";
    $conn->prepare($sql)->execute([
        $_POST["name"], $_POST["email"], $_POST["course"]
    ]);
    header("Location: index.php");
    exit;
}

// UPDATE STUDENT
if(isset($_POST["update"])){
    $sql = "UPDATE students SET name=?, email=?, course=? WHERE id=?";
    $conn->prepare($sql)->execute([
        $_POST["name"], $_POST["email"], $_POST["course"], $_POST["id"]
    ]);
    header("Location: index.php");
    exit;
}

// DELETE STUDENT
if(isset($_GET["delete"])){
    $sql = "DELETE FROM students WHERE id=?";
    $conn->prepare($sql)->execute([$_GET["delete"]]);
    header("Location: index.php");
    exit;
}

// LOAD DATA FOR EDIT FORM
$edit = null;
if(isset($_GET["edit"])){
    $sql = "SELECT * FROM students WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_GET["edit"]]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// FETCH STUDENT LIST
$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Manager</title>
<style>
body{font-family:Arial;background:#eef2f5;padding:30px}
.box{max-width:850px;margin:auto;background:#fff;padding:20px;
     border-radius:8px;box-shadow:0 8px 20px rgba(0,0,0,.08)}
input{width:100%;padding:8px;margin:6px 0}
button{padding:8px 12px;border:0;background:#007bff;color:#fff;
       border-radius:5px;cursor:pointer}
table{width:100%;border-collapse:collapse;margin-top:12px}
th,td{border:1px solid #ccc;padding:8px}
a{margin-right:6px}
</style>
</head>
<body>

<div class="box">

<h2><?php echo $edit ? "Edit Student" : "Add Student"; ?></h2>

<form method="POST">
<?php if($edit): ?>
<input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
<?php endif; ?>

<input type="text" name="name" placeholder="Name" required
       value="<?php echo $edit['name'] ?? ''; ?>">

<input type="email" name="email" placeholder="Email" required
       value="<?php echo $edit['email'] ?? ''; ?>">

<input type="text" name="course" placeholder="Course" required
       value="<?php echo $edit['course'] ?? ''; ?>">

<button name="<?php echo $edit ? 'update' : 'add'; ?>">
<?php echo $edit ? 'Update' : 'Add Student'; ?>
</button>

<?php if($edit): ?><a href="index.php">Cancel</a><?php endif; ?>
</form>

<h2>Student List</h2>

<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th>
</tr>

<?php foreach($students as $s): ?>
<tr>
<td><?php echo $s['id']; ?></td>
<td><?php echo $s['name']; ?></td>
<td><?php echo $s['email']; ?></td>
<td><?php echo $s['course']; ?></td>
<td>
<a href="?edit=<?php echo $s['id']; ?>">Edit</a>
<a href="?delete=<?php echo $s['id']; ?>"
   onclick="return confirm('Delete this student?');">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>

</div>
</body>
</html>
