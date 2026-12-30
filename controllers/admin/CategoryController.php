<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
class CategoryController
{
    protected string $page = "category";
    protected string $label = "danh mục";
    protected string $daoClass = CategoryDAO::class;
    protected string $modelClass = Category::class;

    public function index(): void
    {
        $items = [];
        $error = "";
        try {
            $items = (new $this->daoClass())->getAll();
        } catch (PDOException $ex) {
            $error = "Không thể tải dữ liệu.";
        }
        $this->render("index", ["title" => "Quản lý {$this->label}", "items" => $items, "error" => $error]);
    }
    public function create(): void { $this->form(new $this->modelClass()); }
    public function edit(): void
    {
        try {
            $item = (new $this->daoClass())->getById((int)($_GET["id"] ?? 0));
        } catch (PDOException $ex) {
            $item = null;
        }
        if (!$item) $this->redirect("not_found");
        $this->form($item);
    }
    public function store(): void { $this->save(false); }
    public function update(): void { $this->save(true); }

    public function delete(): void
    {
        $this->requirePost();
        try {
            $ok = (new $this->daoClass())->delete((int)($_POST["id"] ?? 0));
        } catch (PDOException $ex) {
            $ok = false;
        }
        $this->redirect($ok ? "deleted" : "delete_failed");
    }

    private function save(bool $isUpdate): void
    {
        $this->requirePost();
        $item = new $this->modelClass(trim($_POST["name"] ?? ""));
        $item->id = $isUpdate ? (int)($_POST["id"] ?? 0) : null;
        $item->slug = trim($_POST["slug"] ?? "") ?: null;
        $item->description = trim($_POST["description"] ?? "");
        $item->status = (int)($_POST["status"] ?? 1);

        if ($item->name === "") {
            $error = "Tên không được để trống.";
        } elseif (mb_strlen($item->name) > 100 || mb_strlen($item->slug ?? "") > 150) {
            $error = "Tên hoặc slug quá dài.";
        } elseif (!in_array($item->status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $dao = new $this->daoClass();
                $isUpdate ? $dao->update($item) : $dao->insert($item);
                $this->redirect("saved");
            } catch (PDOException $ex) {
                $error = "Không thể lưu (slug có thể bị trùng).";
            }
        }
        $this->form($item, $error);
    }
    private function form(Category $item, string $error = ""): void
    {
        $view = $item->id ? "edit" : "create";
        $title = ($item->id ? "Cập nhật " : "Thêm ") . $this->label;
        $this->render($view, compact("title", "item", "error"));
    }
    private function render(string $view, array $data): void
    {
        extract($data);
        $page = $this->page;
        $label = $this->label;
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/$view.php"; // dùng chung cho thương hiệu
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
        header("Location: " . BASE_URL . "/admin/index.php?page={$this->page}&mess=$mess");
        exit;
    }
}