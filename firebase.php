<?php
require __DIR__.'/vendor/autoload.php';

use Kreait\Firebase\Factory;

$factory = (new Factory)
    ->withServiceAccount(__DIR__.'/firebase_key.json')
    ->withDatabaseUri('https://sunsweep-d44e1-default-rtdb.asia-southeast1.firebasedatabase.app/');

$database = $factory->createDatabase();
?>
