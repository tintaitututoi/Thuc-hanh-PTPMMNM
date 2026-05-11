<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="text-center mb-4">Thông tin sản phẩm</h2>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Tên sản phẩm</label>
                            <input type="text" name="name" class="form-control" value="<?php echo isset($product) ? htmlspecialchars($product->getName()) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo isset($product) ? htmlspecialchars($product->getDescription()) : ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Giá</label>
                            <input type="number" name="price" class="form-control" value="<?php echo isset($product) ? $product->getPrice() : ''; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Lưu thông tin</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="/project1/Product/list">Quay lại danh sách</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>