<?php

class Category extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'categories';
    }

    public function all()
    {
        try {
            $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            die("Lỗi Khi thêm dữ liệu" . $e->getMessage());
        }
    }

    public function find($id)
    {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id=:id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            die("Lỗi Khi thêm dữ liệu" . $e->getMessage());
        }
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

    public function update($id, $data)
    {
        try {
            $sql = "UPDATE {$this->table} SET name=:name, description=:description WHERE id=:id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                'id' => $id,
                'name' => $data['name'],
                'description' => $data['description'],
            ]);
            return true;
        } catch (PDOException $e) {
            die("Lỗi Khi thêm dữ liệu" . $e->getMessage());
        }
    }


    public  function delete($id)
    {
        try {
            $sql = "DELETE FROM {$this->table} WHERE id= :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['id' => $id]);
            return true;
        } catch (PDOException $e) {
            die("Lỗi Khi thêm dữ liệu" . $e->getMessage());
        }
    }
}
