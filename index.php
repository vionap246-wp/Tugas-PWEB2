<?php
require_once "Mahasiswa.php";
require_once "Dosen.php";
require_once "Staff.php";

$users = [
    new Mahasiswa("Viona Oktoro Putri", "2311700023"),
    new Dosen("Gusti", "992305"),
    new Staff("Luna", "Marketing")
];

foreach ($users as $user) {
    $user->tampilkanInfoUser();

    if ($user instanceof Login) {
        $user->login("username", "1234");
    }
}
