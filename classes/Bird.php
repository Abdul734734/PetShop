<?php
require_once 'Pet.php';

class Bird extends Pet
{
    public function doAction()
    {
        return "Tweet-tweet! I spotted a worm and it’s mine now.";
    }
}
