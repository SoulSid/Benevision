<?php
/** Amorçage admin : bootstrap + exige une session authentifiée. */
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/queries.php';
require_login();
