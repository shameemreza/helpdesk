<?php

setcookie('user', '', time() - 999999, '/');
setcookie('user_sig', '', time() - 999999, '/');
header('Location: ./');
die();