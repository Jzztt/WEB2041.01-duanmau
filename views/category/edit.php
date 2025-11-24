<div class="col-12">
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <form action="<?= BASE_URL ?>?act=category-update" method="POST">
                <input type="hidden" name="id" value="<?= $category['id'] ?>">
                <div>
                    <label for="name"> Tên Thể loại</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= $category['name'] ?>">
                </div>
                <div>
                    <label for="description">Mô tả</label>
                    <textarea rows="4" class="form-control" id="description" name="description" value="<?= $category['description'] ?>"> </textarea>
                </div>

                <div>
                    <button class=" btn btn-primary" type="submit"> Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>