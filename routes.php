<?php
require_once 'controllers/ProductController.php';
require_once 'controllers/UserController.php';

$product = new ProductController();
$user = new UserController();

$action = $_GET['action'] ?? 'showLogin';
$id = $_GET['id'] ?? null;

// 🔒 proteksi login
$public = ['showLogin', 'login'];

if (!isset($_SESSION['user']) && !in_array($action, $public)) {
    header("Location: index.php?action=showLogin");
    exit;
}

switch ($action) {

    case 'showLogin': $user->showLogin(); break;
    case 'login': $user->login(); break;
    case 'logout': $user->logout(); break;

    case 'home': include 'views/home.php'; break;

    // produk
    case 'index': $product->index(); break;
    case 'create': $product->create(); break;
    case 'store': $product->store(); break;
    case 'edit': $product->edit($id); break;
    case 'update': $product->update($id); break;
    case 'delete': $product->delete($id); break;

    // user
    case 'user_index': $user->index(); break;
    case 'user_create': $user->create(); break;
    case 'user_store': $user->store(); break;
    case 'user_edit': $user->edit($id); break;
    case 'user_update': $user->update($id); break;
    case 'user_delete': $user->delete($id); break;

    default: include 'views/home.php'; break;
}