<div class="col-12">
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <form action="<?= BASE_URL ?>?act=category-store" method="POST">
                <div>
                    <label for="name"> Tên Thể loại</label>
                    <input type="text" class="form-control" id="name" name="name">
                </div>
                <div>
                    <label for="description">Mô tả</label>
                    <textarea rows="4" class="form-control" id="description" name="description"> </textarea>
                </div>

                <div>
                    <button class="btn btn-primary" type="submit"> Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>