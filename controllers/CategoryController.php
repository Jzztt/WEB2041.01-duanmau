<?php
class CategoryController
{
    private $categoryModel;
    public function __construct()
    {
        $this->categoryModel = new Category();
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
                // header('Location:' . BASE_URL . '?act=category-create');
            } else {
                $_SESSION['errors'] = $errors;
                header('Location:' . BASE_URL . '?act=category-create');
                exit;
            }
        }
    }
}
