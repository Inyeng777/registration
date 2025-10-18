<?php
session_start();

// Initialize student list
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// ===== DELETE STUDENT =====
if (isset($_GET['delete'])) {
    $index = intval($_GET['delete']);
    if (isset($_SESSION['students'][$index])) {
        unset($_SESSION['students'][$index]);
        $_SESSION['students'] = array_values($_SESSION['students']); // reindex array
    }
    header("Location: index.php");
    exit();
}

// ===== EDIT STUDENT FORM =====
$editIndex = null;
$editStudent = null;
if (isset($_GET['edit'])) {
    $editIndex = intval($_GET['edit']);
    if (isset($_SESSION['students'][$editIndex])) {
        $editStudent = $_SESSION['students'][$editIndex];
    }
}

// ===== SAVE UPDATED STUDENT =====
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_index'])) {
    $updateIndex = intval($_POST['update_index']);
    if (isset($_SESSION['students'][$updateIndex])) {
        $_SESSION['students'][$updateIndex] = [
            'firstname' => htmlspecialchars($_POST['firstname']),
            'lastname' => htmlspecialchars($_POST['lastname']),
            'middlename' => htmlspecialchars($_POST['middlename']),
            'email' => htmlspecialchars($_POST['email']),
            'age' => htmlspecialchars($_POST['age']),
            'gender' => htmlspecialchars($_POST['gender']),
            'subject' => htmlspecialchars($_POST['subject'])
        ];
    }
    header("Location: index.php");
    exit();
}

// ===== ADD NEW STUDENT =====
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['update_index'])) {
    $student = [
        'firstname' => htmlspecialchars($_POST['firstname']),
        'lastname' => htmlspecialchars($_POST['lastname']),
        'middlename' => htmlspecialchars($_POST['middlename']),
        'email' => htmlspecialchars($_POST['email']),
        'age' => htmlspecialchars($_POST['age']),
        'gender' => htmlspecialchars($_POST['gender']),
        'subject' => htmlspecialchars($_POST['subject'])
    ];
    $_SESSION['students'][] = $student;
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #2196F3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #2196F3;
            color: white;
        }
        .delete-btn, .edit-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }
        .delete-btn { background-color: #f44336; }
        .edit-btn { background-color: #ff9800; }
        .delete-btn:hover { background-color: #d32f2f; }
        .edit-btn:hover { background-color: #e68900; }
        .nav-btn {
            display: inline-block;
            margin-top: 15px;
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .nav-btn:hover {
            background-color: #43A047;
        }
        .edit-form {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        input, select {
            width: 100%;
            padding: 6px;
            margin-bottom: 10px;
        }
        button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        button[type="submit"] {
            background-color: #4CAF50;
        }
        .cancel {
            background-color: #f44336;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Registered Students</h2>

    <!-- Edit Form -->
    <?php if ($editStudent): ?>
    <div class="edit-form">
        <h3>Edit Student Information</h3>
        <form method="post" action="index.php">
            <input type="hidden" name="update_index" value="<?= $editIndex ?>">
            <input type="text" name="firstname" value="<?= $editStudent['firstname'] ?>" required>
            <input type="text" name="middlename" value="<?= $editStudent['middlename'] ?>" required>
            <input type="text" name="lastname" value="<?= $editStudent['lastname'] ?>" required>
            <input type="email" name="email" value="<?= $editStudent['email'] ?>" required>
            <input type="number" name="age" value="<?= $editStudent['age'] ?>" required>
            <select name="gender" required>
                <option value="Male" <?= $editStudent['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $editStudent['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $editStudent['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
            <select name="subject" required>
                <option value="ITELECTV3" <?= $editStudent['subject'] == 'ITELECTV3' ? 'selected' : '' ?>>ITELECTV3</option>
                <option value="ETHICS" <?= $editStudent['subject'] == 'ETHICS' ? 'selected' : '' ?>>ETHICS</option>
                <option value="PRO_EL1" <?= $editStudent['subject'] == 'PRO_EL1' ? 'selected' : '' ?>>PRO_EL1</option>
                <option value="PRO_EL2" <?= $editStudent['subject'] == 'PRO_EL2' ? 'selected' : '' ?>>PRO_EL2</option>
                <option value="TECHNOPRENEURSHIP" <?= $editStudent['subject'] == 'TECHNOPRENEURSHIP' ? 'selected' : '' ?>>TECHNOPRENEURSHIP</option>
                <option value="CIA311" <?= $editStudent['subject'] == 'CIA311' ? 'selected' : '' ?>>CIA311</option>
            </select>
            <button type="submit">Update</button>
            <a href="index.php" class="cancel">Cancel</a>
        </form>
    </div>
    <?php endif; ?>

    <!-- Student Table -->
    <?php if (count($_SESSION['students']) > 0): ?>
    <table>
        <tr>
            <th>Student#</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Subject</th>
            <th>Action</th>
        </tr>
        <?php foreach ($_SESSION['students'] as $index => $s): ?>
        <tr>
            <td><?= $index + 101 ?></td>
            <td><?= $s['firstname'] . " " . $s['middlename'] . " " . $s['lastname'] ?></td>
            <td><?= $s['email'] ?></td>
            <td><?= $s['age'] ?></td>
            <td><?= $s['gender'] ?></td>
            <td><?= $s['subject'] ?></td>
            <td>
                <a href="?edit=<?= $index ?>" class="edit-btn">Edit</a>
                <a href="?delete=<?= $index ?>" class="delete-btn" onclick="return confirm('Are you sure you want to DELETE this student?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
    <p>No students registered yet.</p>
    <?php endif; ?>

    <a href="main.html" class="nav-btn">Add Student</a>
</div>
</body>
</html>
