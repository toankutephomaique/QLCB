# Hệ Thống Authentication

## Cài đặt

1. **Chạy migration để tạo bảng users:**

```bash
php artisan migrate
```

2. **Chạy seeder để tạo user mẫu:**

```bash
php artisan db:seed --class=UserSeeder
```

Hoặc chạy tất cả seeders:

```bash
php artisan db:seed
```

3. **Chạy fresh migration (xóa dữ liệu cũ và tạo lại):**

```bash
php artisan migrate:fresh --seed
```

## Tài khoản demo

Sau khi chạy seeder, bạn có thể đăng nhập với các tài khoản sau:

### Admin:

-   Username: `trienkhaiweb`
-   Password: `123456`

hoặc

-   Username: `admin`
-   Password: `admin123`

### User thường:

-   Username: `user`
-   Password: `123456`

## Cấu trúc Authentication

### Routes:

-   `GET /login` - Hiển thị form đăng nhập
-   `POST /login` - Xử lý đăng nhập
-   `POST /logout` - Đăng xuất
-   `GET /dashboard` - Trang dashboard (chỉ admin)
-   `GET /home` - Trang chủ (user thường)

### Controllers:

-   `AuthController` - Xử lý login/logout
-   `DashboardController` - Trang admin
-   `HomeController` - Trang user

### Middleware:

-   `auth` - Kiểm tra đã đăng nhập
-   `role:admin` - Kiểm tra quyền admin

### Model User:

```php
protected $fillable = ['username', 'password', 'role', 'status'];
```

Methods:

-   `isAdmin()` - Kiểm tra có phải admin
-   `isActive()` - Kiểm tra tài khoản active

## Cách sử dụng

### Bảo vệ route:

```php
Route::middleware('auth')->group(function () {
    // Routes yêu cầu đăng nhập
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Routes chỉ dành cho admin
});
```

### Trong Controller:

```php
// Lấy user hiện tại
$user = auth()->user();

// Kiểm tra đã đăng nhập
if (auth()->check()) {
    // ...
}

// Kiểm tra là admin
if (auth()->user()->isAdmin()) {
    // ...
}
```

### Trong Blade:

```blade
@auth
    Xin chào, {{ auth()->user()->username }}!
@endauth

@guest
    <a href="{{ route('login') }}">Đăng nhập</a>
@endguest
```

## Chạy ứng dụng

```bash
php artisan serve
```

Sau đó truy cập: http://localhost:8000/login
