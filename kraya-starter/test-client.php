<?php
require_once __DIR__ . "/classes/Client.php"; 
try {
    $client1 = new Client('Amrani', 'Sara', '0600000001' , 'RC001', 'sara@gmail.com', 'Nador', '2024-05-10', 'Facebook', 'Client fidele');
    echo $client1->getNom() . '<br>';
    echo $client1->getPrenom() . '<br>';
    echo $client1->getTelephone() . '<br>';
    echo $client1->getEmail() . '<br>';
    echo $client1->nomComplet() . '<br>';
    //$client1->telephone = 'abc';
    $client2 = new Client('Bennani', 'Karim', '1234', 'RC002', null, 'Nador', null, null, null);
    echo $client2->getNom() . '<br>';
    echo $client2->getPrenom() . '<br>';
    echo $client2->getTelephone() . '<br>';
    echo $client2->getEmail() . '<br>';
    echo $client2->nomComplet() . '<br>';
    echo $client2->nomComplet();
}
catch (InvalidArgumentException $e) {
    echo $e->getMessage();
}
?>