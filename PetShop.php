<?php
require_once 'classes/Dog.php';
require_once 'classes/Cat.php';
require_once 'classes/Bird.php';

class PetShop
{
    public function addPet($type, $name, $age)
    {
        if (!isset($_SESSION['pets'])) {
            $_SESSION['pets'] = [];
        }

        switch ($type) {
            case 'Dog':
                $pet = new Dog($name, $age);
                break;
            case 'Cat':
                $pet = new Cat($name, $age);
                break;
            case 'Bird':
                $pet = new Bird($name, $age);
                break;
            default:
                return;
        }

        $_SESSION['pets'][] = $pet;
    }

    public function listPets()
    {
        if (empty($_SESSION['pets'])) {
            echo "<p>No pets yet.</p>";
            return;
        }

        foreach ($_SESSION['pets'] as $index => $pet) {
            echo "<div style=' display:flex; justify-content:space-between;padding:20px 0px'>";
            echo "<p>" . $pet->greet() . "</p>";
            echo "<p><strong>Action:</strong> " . $pet->doAction() . "</p>";
            echo '<form method="post" style="display:inline;">
                    <button type="submit" name="delete" value="' . $index . '" onclick="return confirm(\'Delete this pet?\')">Delete</button>
                  </form>';
            echo "</div><hr>";
        }
    }

    public function removePet($index)
    {
        if (isset($_SESSION['pets'][$index])) {
            unset($_SESSION['pets'][$index]);
            $_SESSION['pets'] = array_values($_SESSION['pets']); // reindex array
        }
    }
}
