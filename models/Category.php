<?php

class Category extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'categories';
    }


    public function create($data)
    {
        try {

            $name = $data['name'];
            $description = $data['description'];

            $sql = "INSERT INTO  {$this->table} (name, description) VALUES (?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$name, $description]);
            return true;
        } catch (PDOException $e) {
            die("Lỗi Khi thêm dữ liệu" . $e->getMessage());
        }
    }
}
