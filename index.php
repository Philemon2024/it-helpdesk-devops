<?php

require_once __DIR__ . '/app/includes/auth.php';

if (is_logged_in()) {

    redirect(dashboard_url());

} else {

    redirect('/app/auth/login.php');

}