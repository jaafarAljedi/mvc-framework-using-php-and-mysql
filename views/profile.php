<?php

use app\core\Application;
$this->pageTitle = 'Profile';
$user = Application::$app->user;
$username = 'to our page';
if ($user) {
    $username = $user->getDisplayName();
}
?>
<h1>profile</h1>
<h4><?= "name : " . $username ?></h4>