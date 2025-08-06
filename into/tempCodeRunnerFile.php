<?php
        if( isset($_POST['btn']) ) {
            $email = $_POST['email'];
            $pass = $_POST['pass'];
            ?>

                <h1> <?= $email ?> </h1>
                <h1> <?= $pass ?> </h1>
            <?php
        }
        ?>