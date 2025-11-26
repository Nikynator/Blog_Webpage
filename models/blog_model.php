<?php
require 'core/database.php';

$dbCon = connectToLocalDatabase();
$stmt = $dbCon->query('SELECT * FROM `blogs`');

foreach($stmt->fetchAll() as $blog){
    $posts[] = $blog;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $title = $_POST['title'] ?? '';
    $Blog = $_POST['Blog']?? '';
    $imgURL = $_POST['imgURL'] ?? '';
    //$stmt = $dbCon->prepare(INSERT  INTO `blogs`);
    //$stmt->execute();
    //$stmt = $dbCon->query('INSERT  INTO `blogs`');
//    $stmt = $dbCon->prepare('Insert into blogs(Name,Titel,Blog,Bildlink) values($name,$title,$Blog,$imgURL)');
//    $stmt->execute();
    $stmt = $dbCon->prepare('INSERT INTO blogs (Name, Titel, Inhalt, Bildlink) VALUES (:Name, :Title, :Blog, :imgURL)');

    $stmt->execute([
        ':Name' => $name,
        ':Title' => $title,
        ':Blog' => $Blog,
        ':imgURL' => $imgURL
    ]);
}





/*
$posts = [
    [
        'created_by' => 'John Doe',
        'post_title' => 'Tolles Wetter',
        'post_text' => 'Ich liebe Schnee! Dann kann ich einen Schneemann bauen. Juhui!',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Susanne Klein',
        'post_title' => 'Ferien',
        'post_text' => 'Am liebsten mache ich am Meer Ferien. Weil es dort meistens warm ist, und weil es dort ein Meer hat.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],
    [
        'created_by' => 'Max Muster',
        'post_title' => 'Katze',
        'post_text' => 'Mein Lieblingstier ist die Katze. Ich habe zwei davon, sie sind so verschmust.',
        'created_at' => '2024-11-22'
    ],

];
*/