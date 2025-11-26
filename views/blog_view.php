<?php 
    require 'views/templates/header.php';
    require 'models/blog_model.php';
?>

<h1 class="title is-3" style="position: fixed; top: 70px; margin-left: 2%">Blog</h1>
    <div class="box" style = "border-radius: 5px;width: 33%; position: fixed; top: 120px; left: 2%; height: 85%">
        <form action="" method="post">
        <input class="box" placeholder="Enter your Name here" required name="name" style ="width: 95%; margin-left: 2%; margin-top: 2%; margin-bottom:2%;">
        <input class="box" type="text" placeholder="Enter your Title here" name="title" required style ="width: 95%; margin-left: 2%; margin-top: 2%; margin-bottom:2%;">
        <textarea class="box" name="Blog" id="Blog_Textarea" cols="30" rows="10" placeholder="Enter your Blog Text here" style ="width: 95%; margin-left: 2%; margin-top: 2%; margin-bottom: 2%;"></textarea>
        <input class="box" type= "text" name="imgURL" placeholder="Enter a image URL here" style ="width: 95%; margin-left: 2%; margin-top: 2%;">
        <button type="submit" class = "button" style="margin-left: 2%; width: 95%; height: 60px;">Submit</button>
        </form>
    </div>
<div style="margin-top: 99px; ">
    <div style="margin-left: 38%; width: 60%; position: absolute" class="box">
        <?php foreach ($posts as $post) : ?>
        <div style = "border-radius: 5px;width: 100%;">
        <h2 class="title is-5 has-text-dark-35"><?= $post["Titel"] ?></h2>
        <br>
        <p><?= $post["Inhalt"] ?></p>
        <br>
        <img src="<?= $post["Bildlink"]?>" alt="User input Image">
        <br>
        <p>Geschrieben von: <?= $post["Name"] ?></p>
        <br>
        <p><?= $post["Datum"] ?></p>
        <p></p>
        <div>
        <?php endforeach; ?>
    </div>
</div>