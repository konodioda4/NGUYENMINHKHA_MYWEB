<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";
class UserController
{
    private array $roles = ["admin", "staff", "customer"];

    public function index(): void
    {
        $items = [];
        $error = "";
        try {
            $items = (new UserDAO())->getAll();
        } catch (PDOException $ex) {
            $error = "Không thể tải dữ liệu.";
        }
        $this->render("index", ["title" => "Quản lý người dùng", "items" => $items, "error" => $error]);
    }
    public function create(): void
    {
        $user = new User();
        $user->role = "customer";
        $user->status = 1;
        $this->form($user);
    }
    public function edit(): void
    {
        try {
            $user = (new UserDAO())->getById((int)($_GET["id"] ?? 0));
        } catch (PDOException $ex) {
            $user = null;
        }
        if (!$user) $this->redirect("not_found");
        $this->form($user);
    }
    public function store(): void { $this->save(false); }
    public function update(): void { $this->save(true); }

    public function delete(): void
    {
        $this->requirePost();
        try {
            $ok = (new UserDAO())->delete((int)($_POST["id"] ?? 0));
        } catch (PDOException $ex) {
            $ok = false;
        }
        $this->redirect($ok ? "deleted" : "delete_failed");
    }
    private function save(bool $isUpdate): void
    {
        $this->requirePost();
        $user = new User();
        $user->id = $isUpdate ? (int)($_POST["id"] ?? 0) : null;
        foreach (["fullname", "username", "email", "phone", "address", "role"] as $field) {
            $user->$field = trim($_POST[$field] ?? "");
        }
        $user->status = (int)($_POST["status"] ?? 1);
        $password = $_POST["password"] ?? "";

        $error = $this->validate($user, $password, $isUpdate);
        if ($error === "") {
            try {
                $dao = new UserDAO();
                $isUpdate ? $dao->update($user, $password) : $dao->insert($user, $password);
                $this->redirect("saved");
            } catch (PDOException $ex) {
                $error = $ex->getCode() === "23000" ? "Tên đăng nhập hoặc email đã tồn tại." : "Không thể lưu dữ liệu.";
            }
        }
        $this->form($user, $error);
    }
    private function validate(User $u, string $password, bool $isUpdate): string
    {
        if ($u->fullname === "" || $u->username === "") return "Họ tên và tên đăng nhập không được để trống.";
        if (mb_strlen($u->fullname) > 100 || mb_strlen($u->username) > 50) return "Họ tên hoặc tên đăng nhập quá dài.";
        if (!filter_var($u->email, FILTER_VALIDATE_EMAIL) || mb_strlen($u->email) > 150) return "Email không hợp lệ.";
        if (mb_strlen($u->phone) > 20 || mb_strlen($u->address) > 255) return "Số điện thoại hoặc địa chỉ quá dài.";
        if ((!$isUpdate || $password !== "") && strlen($password) < 6) return "Mật khẩu phải có ít nhất 6 ký tự.";
        if (!in_array($u->role, $this->roles, true) || !in_array($u->status, [0, 1], true)) return "Vai trò hoặc trạng thái không hợp lệ.";
        return "";
    }
    private function form(User $user, string $error = ""): void
    {
        $this->render($user->id ? "edit" : "create", [
            "title" => $user->id ? "Cập nhật người dùng" : "Thêm người dùng",
            "user" => $user, "error" => $error, "roles" => $this->roles,
        ]);
    }
    private function render(string $view, array $data): void
    {
        extract($data);
        $page = "user";
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/$view.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
    private function requirePost(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Phương thức không được hỗ trợ.");
        }
    }
    private function redirect(string $mess): void
    {
        header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=$mess");
        exit;
    }
}