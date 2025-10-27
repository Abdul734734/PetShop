<?php
require_once 'classes/Dog.php';
require_once 'classes/Cat.php';
require_once 'classes/Bird.php';
require_once 'PetShop.php';

session_start();

$petShop = new PetShop();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'] ?? '';
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? 0;
    if ($type && $name && $age) {
        $petShop->addPet($type, $name, $age);
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $index = (int)$_POST['delete'];
    $petShop->removePet($index);
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>PetShop</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Pet Shop</h1>
    <form method="post">
        <label>Pet Type:</label>
        <select name="type" required>
            <option value="">--Select--</option>
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Bird">Bird</option>
        </select>

        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Age:</label>
        <input type="number" name="age" required min="0">

        <button type="submit">Add Pet</button>
    </form>

    <h2>Pet List:</h2>
    <div class="displayPet">
        <?php $petShop->listPets(); ?>
    </div>
</body>

</html>