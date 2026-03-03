<?php
use app\core\Application;
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- this is related to the router class because the router class is rendering the view  -->
    <title><?= $this->pageTitle ?></title>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0"
                style="display:flex;flex-direction:row;justify-content:space-around">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="/public/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/public/contact">Contact</a>
                </li>
                <?php if (Application::isGeust()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/public/login">login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/public/register">register</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/public/logout">
                            Logout
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/public/profile">
                            Profile
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <!-- if the message exists for the key display it  -->
    <?php if (Application::$app->session->getFlashMessage('success')): ?>
        <div class="alert alert-success">
            <!-- displaying the message -->
            <?= Application::$app->session->getFlashMessage('success') ?>
        </div>
    <?php endif; ?>
    {{content}}
    <style>
        * {
            font-family: cursive;
            text-decoration: none;
        }

        h1 {
            color: #0064ff;

        }

        ul {
            list-style: none;
        }
        li{
            padding: 3px;
            width: 75px;
            background-color:#0064ff69;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</body>

</html>