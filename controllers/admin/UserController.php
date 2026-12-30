<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $title = "Quản lý người dùng";
        $users = [];
        $error = "";

        try {
            $userDAO = new UserDAO();
            $users = $userDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm người dùng";
        $error = "";
        $user = new User();

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Thêm người dùng";
        $error = "";
        $user = $this->readForm();
        $password = $_POST["password"] ?? "";

        $error = $this->validate($user, $password, false);

        if ($error === "") {
            try {
                $userDAO = new UserDAO();
                if ($userDAO->insert($user, $password)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=created");
                    exit;
                }
                $error = "Thêm người dùng không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm người dùng. Username hoặc Email có thể đã tồn tại.";
            }
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $title = "Cập nhật người dùng";
        $error = "";
        $id = (int)($_GET["id"] ?? 0);

        try {
            $userDAO = new UserDAO();
            $user = $userDAO->getById($id);
            if ($user === null) {
                header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=not_found");
                exit;
            }
        } catch (PDOException $e) {
            header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=load_failed");
            exit;
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $password = $_POST["password"] ?? "";
        $title = "Cập nhật người dùng";
        $error = "";

        try {
            $userDAO = new UserDAO();
            $user = $userDAO->getById($id);

            if ($user === null) {
                header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=not_found");
                exit;
            }

            $formUser = $this->readForm();
            $formUser->id = $id;
            $error = $this->validate($formUser, $password, true);

            if ($error === "") {
                if ($userDAO->update($formUser, $password)) {
                    header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=updated");
                    exit;
                }
                $error = "Cập nhật người dùng không thành công.";
            }

            $user = $formUser;
        } catch (PDOException $e) {
            $error = "Không thể cập nhật người dùng.";
            $user = $this->readForm();
            $user->id = $id;
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $userDAO = new UserDAO();
            $mess = $userDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=" . $mess);
        exit;
    }

    private function readForm(): User
    {
        $user = new User();
        $user->fullname = trim($_POST["fullname"] ?? "");
        $user->username = trim($_POST["username"] ?? "");
        $user->email = trim($_POST["email"] ?? "");
        $user->phone = trim($_POST["phone"] ?? "");
        $user->address = trim($_POST["address"] ?? "");
        $user->role = trim($_POST["role"] ?? "customer");
        $statusValue = $_POST["status"] ?? "1";
        $user->status = in_array($statusValue, ["0", "1"], true) ? (int)$statusValue : -1;
        return $user;
    }

    private function validate(User $user, string $password, bool $isUpdate): string
    {
        if ($user->fullname === "" || $user->username === "" || $user->email === "") {
            return "Họ tên, tên đăng nhập và Email không được để trống.";
        }

        if (mb_strlen($user->fullname) > 100 || mb_strlen($user->username) > 50) {
            return "Họ tên hoặc tên đăng nhập vượt quá độ dài cho phép.";
        }

        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL) || mb_strlen($user->email) > 150) {
            return "Email không hợp lệ.";
        }

        if (mb_strlen($user->phone ?? "") > 20 || mb_strlen($user->address ?? "") > 255) {
            return "Số điện thoại hoặc địa chỉ vượt quá độ dài cho phép.";
        }

        if (!$isUpdate && $password === "") {
            return "Mật khẩu không được để trống.";
        }

        if (!in_array($user->role, ["admin", "staff", "customer"], true)) {
            return "Vai trò không hợp lệ.";
        }

        if (!in_array($user->status, [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }

        return "";
    }
}