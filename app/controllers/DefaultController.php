<?php
class DefaultController
{
    public function index() {
        echo '<!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>HUTECH Project 1</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
            <div class="card shadow-lg p-5 text-center" style="max-width: 500px; width: 100%;">
                <h1 class="display-4 text-primary fw-bold mb-4">HELLO HUTECH</h1>
                <p class="text-secondary mb-4">Chào mừng bạn đến với hệ thống quản lý sản phẩm phiên bản MVC đơn giản.</p>
                
                <div class="d-grid gap-3">
                    <a href="/project1/Product/list" class="btn btn-success btn-lg shadow-sm">
                        📂 Xem danh sách sản phẩm
                    </a>
                    
                    <a href="/project1/Product/add" class="btn btn-outline-primary shadow-sm">
                        ➕ Thêm sản phẩm mới
                    </a>
                </div>
                
                <div class="mt-5 text-muted small">
                    Phát triển bởi SV HUTECH - 2026
                </div>
            </div>
        </body>
        </html>';
    }
}