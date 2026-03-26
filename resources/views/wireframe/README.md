# Hệ thống Quản lý Nhân sự - Phòng CĐS & Sát Hạch

## 🎯 Mô tả dự án

Hệ thống quản lý nhân sự đơn giản được xây dựng bằng HTML, CSS, và JavaScript. Dự án mô phỏng một phần mềm quản lý nhân viên của Phòng Chuyển đổi số & Sát hạch thuộc Sở Giao thông vận tải Quảng Ninh.

## ✨ Tính năng chính

### 🔐 Hệ thống đăng nhập
- **Admin**: `trienkhaiweb` / `123456` - Có toàn quyền quản lý
- **User**: `user` / `123456` - Chỉ xem và chỉnh sửa thông tin cá nhân

### 👥 Quản lý nhân viên
- Xem danh sách tất cả nhân viên
- Thêm nhân viên mới (chỉ Admin)
- Chỉnh sửa thông tin nhân viên
- Xóa nhân viên (chỉ Admin)
- Upload và quản lý ảnh đại diện

### 📊 Sơ đồ tổ chức
- Hiển thị cây phân cấp tổ chức
- Thông tin chi tiết từng nhân viên
- Giao diện trực quan và dễ hiểu

### 👤 Hồ sơ cá nhân
- Xem thông tin cá nhân chi tiết
- Thống kê năm làm việc, trạng thái
- Chỉnh sửa thông tin (theo quyền hạn)

## 🚀 Cách sử dụng

### Khởi chạy dự án
1. Mở file `welcome.html` trong trình duyệt
2. Chọn "Đăng nhập hệ thống" hoặc "Xem sơ đồ tổ chức"

### Đăng nhập
- **Admin**: Sử dụng `trienkhaiweb` / `123456`
- **User**: Sử dụng `user` / `123456`

### Điều hướng
- **Dashboard**: Trang chính hiển thị danh sách nhân viên
- **Thêm nhân viên**: Chỉ Admin có quyền truy cập
- **Chỉnh sửa**: Admin có thể sửa tất cả, User chỉ sửa thông tin của mình
- **Hồ sơ cá nhân**: Xem và chỉnh sửa thông tin cá nhân
- **Sơ đồ tổ chức**: Xem cây phân cấp tổ chức phòng ban

## 📁 Cấu trúc dự án

```
qlns/
├── welcome.html          # Trang chào mừng
├── login.html           # Trang đăng nhập
├── dashboard.html       # Trang chính - danh sách nhân viên
├── add-employee.html    # Trang thêm nhân viên
├── edit-employee.html   # Trang chỉnh sửa nhân viên
├── profile.html         # Trang hồ sơ cá nhân
├── index.html          # Sơ đồ tổ chức (trang demo gốc)
└── assets/
    ├── css/
    │   └── style.css    # CSS chung cho toàn bộ hệ thống
    ├── js/
    │   └── employees-data.js # Dữ liệu nhân viên và functions
    └── images/
        ├── 1.png - 11.png   # Ảnh nhân viên demo
        └── default-avatar.png # Ảnh mặc định
```

## 🎨 Giao diện & UX

### Design System
- **Color Palette**: Sử dụng tone xanh dương chuyên nghiệp
- **Typography**: System fonts cho tốc độ loading
- **Components**: Card-based layout với shadow và border radius
- **Responsive**: Tương thích mobile với sidebar collapse

### Accessibility
- Keyboard navigation support
- Screen reader friendly
- High contrast mode support
- Reduced motion preference respect

## 🔧 Tính năng kỹ thuật

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Grid, Flexbox, Custom Properties
- **JavaScript ES6+**: Modules, localStorage, modern APIs

### Data Management
- **LocalStorage**: Lưu trữ session và preferences
- **JavaScript Objects**: Quản lý dữ liệu nhân viên
- **File API**: Upload và preview ảnh

### Security & Permissions
- **Role-based Access**: Admin vs User permissions
- **Session Management**: Auto logout, route protection
- **Data Validation**: Form validation và sanitization

## 📱 Responsive Design

### Breakpoints
- **Desktop**: ≥ 1024px - Full sidebar + grid layout
- **Tablet**: 768px - 1023px - Collapsible sidebar
- **Mobile**: < 768px - Hidden sidebar với toggle

### Mobile Features
- Touch-friendly buttons (44px minimum)
- Swipe gestures cho navigation
- Optimized form layouts
- Collapsible information sections

## 🔒 Phân quyền chi tiết

### Admin (`trienkhaiweb`)
- ✅ Xem tất cả nhân viên
- ✅ Thêm nhân viên mới
- ✅ Chỉnh sửa bất kỳ nhân viên nào
- ✅ Xóa nhân viên
- ✅ Upload ảnh cho nhân viên
- ✅ Truy cập tất cả trang

### User (`user`)
- ✅ Xem danh sách nhân viên (read-only)
- ❌ Không thể thêm nhân viên
- ✅ Chỉ chỉnh sửa thông tin cá nhân (ID = 11)
- ❌ Không thể xóa nhân viên
- ✅ Chỉnh sửa một số thông tin cơ bản của bản thân
- ❌ Không truy cập được trang thêm nhân viên

## 🎯 Demo Data

Hệ thống đi kèm 11 nhân viên demo mô phỏng cấu trúc thực tế:

1. **Nguyễn Văn A** - Trưởng phòng
2. **Trần Thị B** - Phó phòng (Nghiệp vụ sát hạch)
3. **Phạm L** - Phó phòng (CĐS & HC tổng hợp)
4. **Cao Hữu C** - Tổ trưởng Tổ Sát Hạch
5. **Đỗ D** - Chuyên viên Sát Hạch
6. **Êm N** - Chuyên viên Sát Hạch  
7. **Phạm P** - Chuyên viên Sát Hạch
8. **Mai Q** - Chuyên viên CĐS
9. **Rin H** - Chuyên viên CĐS
10. **Ủy V** - Cán bộ Văn thư
11. **X.Y** - Nhân sự hỗ trợ hành chính

## 🚧 Hướng phát triển

### Phase 2 - Database Integration
- Kết nối với backend API
- Lưu trữ dữ liệu persistent
- Real-time updates

### Phase 3 - Advanced Features  
- Search và filter nâng cao
- Export/Import Excel
- Báo cáo và thống kê
- Email notifications

### Phase 4 - Enterprise Features
- Multi-department support
- Advanced role management
- Audit logs
- Integration với hệ thống khác

## 🐛 Known Issues

1. **Dữ liệu tạm thời**: Data chỉ lưu trong session, refresh sẽ mất
2. **Ảnh upload**: Chỉ lưu dưới dạng base64 trong memory
3. **Validation**: Chưa có server-side validation
4. **Browser support**: Chưa test trên các browser cũ

## 📞 Liên hệ & Hỗ trợ

Dự án được phát triển cho mục đích demo và học tập. Mọi góp ý xin liên hệ qua:

- **Email**: developer@example.com
- **GitHub**: github.com/username/qlns

---

**Lưu ý**: Đây là phiên bản demo, không sử dụng cho môi trường production thực tế.

Cấu trúc CSDL dự kiến:
