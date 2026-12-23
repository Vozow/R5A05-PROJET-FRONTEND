<?php
require_once 'includes/fonctions.php';

session_destroy();
rediriger('authentification.php');
