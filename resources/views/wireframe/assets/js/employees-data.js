// Dữ liệu nhân viên mẫu
const employeesData = [
    {
        id: 1,
        name: "Nguyễn Văn A",
        role: "Trưởng phòng",
        description: "Phụ trách chung, định hướng hoạt động và phê duyệt kế hoạch của phòng.",
        avatar: "assets/images/1.png",
        phone: "0123456789",
        email: "nguyenvana@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Trưởng phòng",
        duties: "Quản lý chung, định hướng chiến lược",
        startDate: "2020-01-15",
        salary: "15000000",
        address: "Hà Nội",
        education: "Thạc sĩ Quản trị kinh doanh"
    },
    {
        id: 2,
        name: "Trần Thị B",
        role: "Phó phòng – Phụ trách nghiệp vụ sát hạch",
        description: "Quản lý lịch thi, hội đồng sát hạch, tổng hợp kết quả và báo cáo định kỳ.",
        avatar: "assets/images/2.png",
        phone: "0123456790",
        email: "tranthib@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Phó phòng",
        duties: "Quản lý nghiệp vụ sát hạch",
        startDate: "2020-03-01",
        salary: "12000000",
        address: "Hà Nội",
        education: "Đại học Luật"
    },
    {
        id: 3,
        name: "Phạm L",
        role: "Phó phòng – Phụ trách chuyển đổi số & HC tổng hợp",
        description: "Quản lý các hệ thống phần mềm, số hóa hồ sơ và công tác hành chính tổng hợp.",
        avatar: "assets/images/3.png",
        phone: "0123456791",
        email: "phaml@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Phó phòng",
        duties: "Chuyển đổi số và hành chính tổng hợp",
        startDate: "2020-05-15",
        salary: "12000000",
        address: "Hà Nội",
        education: "Thạc sĩ Công nghệ thông tin"
    },
    {
        id: 4,
        name: "Cao Hữu C",
        role: "Tổ trưởng Tổ Sát Hạch",
        description: "Điều phối cán bộ coi thi, kiểm tra hồ sơ trước và sau sát hạch.",
        avatar: "assets/images/4.png",
        phone: "0123456792",
        email: "caohuuc@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Tổ trưởng",
        duties: "Điều phối tổ chức sát hạch",
        startDate: "2021-01-10",
        salary: "10000000",
        address: "Quảng Ninh",
        education: "Đại học Giao thông vận tải"
    },
    {
        id: 5,
        name: "Đỗ D",
        role: "Chuyên viên Sát Hạch",
        description: "Nhập liệu, in ấn danh sách thí sinh, hỗ trợ tổ chức kỳ thi.",
        avatar: "assets/images/5.png",
        phone: "0123456793",
        email: "dod@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Chuyên viên",
        duties: "Xử lý hồ sơ và tổ chức thi",
        startDate: "2021-03-15",
        salary: "8000000",
        address: "Quảng Ninh",
        education: "Đại học Kinh tế"
    },
    {
        id: 6,
        name: "Êm N",
        role: "Chuyên viên Sát Hạch",
        description: "Phối hợp với các trung tâm đào tạo, xử lý thay đổi lịch thi.",
        avatar: "assets/images/6.png",
        phone: "0123456794",
        email: "emn@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Chuyên viên",
        duties: "Liên kết với trung tâm đào tạo",
        startDate: "2021-06-01",
        salary: "8000000",
        address: "Quảng Ninh",
        education: "Đại học Sư phạm"
    },
    {
        id: 7,
        name: "Phạm P",
        role: "Chuyên viên Sát Hạch",
        description: "Hỗ trợ công tác tổng hợp kết quả và lưu trữ hồ sơ kỳ thi.",
        avatar: "assets/images/7.png",
        phone: "0123456795",
        email: "phamp@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Chuyên viên",
        duties: "Tổng hợp kết quả và lưu trữ",
        startDate: "2021-09-01",
        salary: "8000000",
        address: "Quảng Ninh",
        education: "Đại học Thống kê"
    },
    {
        id: 8,
        name: "Mai Q",
        role: "Chuyên viên CĐS",
        description: "Quản trị hệ thống, hỗ trợ người dùng, ghi nhận và theo dõi lỗi phát sinh.",
        avatar: "assets/images/8.png",
        phone: "0123456796",
        email: "maiq@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Chuyên viên",
        duties: "Quản trị hệ thống và hỗ trợ kỹ thuật",
        startDate: "2021-11-15",
        salary: "9000000",
        address: "Hà Nội",
        education: "Đại học Bách khoa"
    },
    {
        id: 9,
        name: "Rin H",
        role: "Chuyên viên CĐS",
        description: "Thống kê, trích xuất báo cáo, hỗ trợ lãnh đạo ra quyết định.",
        avatar: "assets/images/9.png",
        phone: "0123456797",
        email: "rinh@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Chuyên viên",
        duties: "Phân tích dữ liệu và báo cáo",
        startDate: "2022-02-01",
        salary: "9000000",
        address: "Hà Nội",
        education: "Thạc sĩ Khoa học máy tính"
    },
    {
        id: 10,
        name: "Ủy V",
        role: "Cán bộ Văn thư",
        description: "Tiếp nhận, lưu trữ, chuyển phát hồ sơ và công văn đến/đi.",
        avatar: "assets/images/10.png",
        phone: "0123456798",
        email: "uyv@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Cán bộ",
        duties: "Quản lý văn thư và hồ sơ",
        startDate: "2022-04-15",
        salary: "7500000",
        address: "Quảng Ninh",
        education: "Cao đẳng Hành chính"
    },
    {
        id: 11,
        name: "X.Y",
        role: "Nhân sự hỗ trợ hành chính",
        description: "Hỗ trợ tiếp dân, sắp xếp lịch làm việc, các công việc hậu cần khác.",
        avatar: "assets/images/11.png",
        phone: "0123456799",
        email: "xy@gmail.com",
        department: "Phòng CĐS & Sát Hạch",
        position: "Nhân viên",
        duties: "Hỗ trợ hành chính và tiếp dân",
        startDate: "2022-07-01",
        salary: "7000000",
        address: "Quảng Ninh",
        education: "Trung cấp Hành chính"
    }
];

// Hàm lấy nhân viên theo ID
function getEmployeeById(id) {
    return employeesData.find(emp => emp.id === parseInt(id));
}

// Hàm thêm nhân viên mới
function addEmployee(employee) {
    const newId = Math.max(...employeesData.map(emp => emp.id)) + 1;
    const newEmployee = { ...employee, id: newId };
    employeesData.push(newEmployee);
    return newEmployee;
}

// Hàm cập nhật thông tin nhân viên
function updateEmployee(id, updatedData) {
    const index = employeesData.findIndex(emp => emp.id === parseInt(id));
    if (index !== -1) {
        employeesData[index] = { ...employeesData[index], ...updatedData };
        return employeesData[index];
    }
    return null;
}

// Hàm xóa nhân viên
function deleteEmployeeById(id) {
    const index = employeesData.findIndex(emp => emp.id === parseInt(id));
    if (index !== -1) {
        return employeesData.splice(index, 1)[0];
    }
    return null;
}