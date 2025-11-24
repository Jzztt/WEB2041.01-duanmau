<?php
class CategoryController
{
    private $categoryModel;
    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    public function index()
    {
        $title = "Quản lý thể loại";
        $view = 'category/index';
        $categories = $this->categoryModel->all();
        require_once  PATH_VIEW_MAIN;
    }

    public function create()
    {
        $title = "Thêm thể loại mới";
        $view = "category/create";
        require_once PATH_VIEW_MAIN;
    }



    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];

            $errors = [];
            if (empty($data['name'])) {
                $errors[] = 'Thên Thể Loại không thể để trống';
            }

            if (empty($errors)) {
                $this->categoryModel->create($data);
                $_SESSION['success'] = 'Thêm Thể loại thành công';
                header('Location:' . BASE_URL . '?act=category');
            } else {
                $_SESSION['errors'] = $errors;
                header('Location:' . BASE_URL . '?act=category-create');
                exit;
            }
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['errors'] = 'ID không hợp lệ';
            header('Location:' . BASE_URL . '?act=category');
            exit;
        }
        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['errors'] = ' Không tìm thấy thể loại';
            header('Location:' . BASE_URL . '?act=category');
            exit;
        }
        $title = 'Sửa thể loại';
        $view = 'category/edit';
        require_once PATH_VIEW_MAIN;
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'] ?? null;
            if (!$id) {
                $_SESSION['errors'] = 'ID không hợp lệ';
                header('Location:' . BASE_URL . '?act=category');
                exit;
            }
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];
            $errors = [];
            if (empty($data['name'])) {
                $errors[] = 'Thên Thể Loại không thể để trống';
            }

            if (empty($errors)) {
                $this->categoryModel->update($id, $data);
                $_SESSION['success'] = 'Cập nhật Thể loại thành công';
                header('Location:' . BASE_URL . '?act=category');
            } else {
                $_SESSION['errors'] = $errors;
                header('Location:' . BASE_URL . '?act=category-edit&id' . $id);
                exit;
            }
        }
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['errors'] = 'ID không hợp lệ';
            header('Location:' . BASE_URL . '?act=category');
            exit;
        }
        $this->categoryModel->delete($id);
        $_SESSION['success'] = 'Xóa thể loại thành công';
        header('Location:' . BASE_URL . '?act=category');
        exit;
    }
}
