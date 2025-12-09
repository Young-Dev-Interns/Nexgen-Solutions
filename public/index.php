<?php

// 1. Include the Composer Autoloader - MUST BE THE FIRST THING
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Load Configuration and Helpers
require_once __DIR__ . '/../includes/config/config.php';
require_once __DIR__ . '/../includes/functions/helpers.php';

// 3. Simple Routing Logic (The Controller)
$request_uri = $_SERVER['REQUEST_URI'];
$route = trim(parse_url($request_uri, PHP_URL_PATH), '/');

// Map routes to view files and data logic
switch ($route) {
    case '': // Home Page
    case 'home':
        // **MODEL ACTION:** Fetch data from DB using a class (e.g., $courses = \App\Course::getLatest(3);)
        $view = 'home.view.php';
        $page_title = 'Welcome Home';
        break;
    case 'about':
        $view = 'about.view.php';
        $page_title = 'About Us';
        break;
    // ... add all other pages (services, contact, etc.)
    default:
        http_response_code(404);
        $view = '404.view.php'; // You'd need to create this file
        $page_title = 'Page Not Found';
        break;
}

// 4. Render the View
require_once __DIR__ . '/../includes/views/header.php';
require_once __DIR__ . '/../includes/views/pages/' . $view;
require_once __DIR__ . '/../includes/views/footer.php';