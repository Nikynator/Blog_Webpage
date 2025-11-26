<?php 
    require "views/templates/header.php";
    require "models/home_model.php";

?>
<div style="margin-top: 50px; margin-left: 2%">
<h1 class="title is-2"><?= $title ?></h1>
<h1 class="title is-1" style="text-align: center">Welcome to my Blog Page</h1>
<h2 class="title is-3" style="text-align: center">Checkout these other Blogs:</h2>
<ul style="justify-content: center; display: flex;flex-wrap:wrap;">
    <?php foreach ($bloggers as $blogger) : ?>
        <li class = "tag" style="height: 60px; width: 150px; margin: 5px;"><a href="home">
                <?= $blogger["blog_von"] ?>
        </li>
    <?php endforeach; ?>
</ul>
</div>