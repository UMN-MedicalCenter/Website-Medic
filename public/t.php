<?php
try {
    new PDO(
        "mysql:host=localhost;dbname=MEDIC_DB",
        "MEDIC_DB",
        "68I3r*sv"
    );
    echo "DB CONNECTED";
} catch (Exception $e) {
    echo $e->getMessage();
}
