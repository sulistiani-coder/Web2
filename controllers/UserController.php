<?php
require_once __DIR__ . '/../models/UserModel.php';

class UserController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    // 🟣 tampil login
    public function showLogin() {
        include 'views/login.php';
    }

    // 🔥 proses login
    public function login() {
        session_start();

        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->model->getUserByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['email'];
            header("Location: index.php?action=home");
        } else {
            header("Location: index.php?action=showLogin&error=1");
        }
    }

    // 🚪 logout
    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?action=showLogin");
    }

    // 📋 CRUD USER
    public function index() {
        $users = $this->model->getAllUsers();
        include 'views/user_list.php';
    }

    public function create() {
        include 'views/user_form.php';
    }

    public function store() {
    $email = $_POST['email'];

    $existing = $this->model->getUserByEmail($email);

    if ($existing) {
        echo "Email sudah digunakan 😭";
        return;
    }

    $this->model->addUser(
        $_POST['name'],
        $email,
        $_POST['password']
    );

    header("Location: index.php?action=user_index");
}

    public function edit($id) {
        $user = $this->model->getUserById($id);
        include 'views/user_form.php';
    }

    public function update($id) {
        $this->model->updateUser($id, $_POST['name'], $_POST['email']);
        header("Location: index.php?action=user_index");
    }

    public function delete($id) {
        $this->model->deleteUser($id);
        header("Location: index.php?action=user_index");
    }
}
?>