-- Tạo cơ sở dữ liệu (nếu chưa có)
CREATE DATABASE IF NOT EXISTS university_admissions;
USE university_admissions;

-- 1. Bảng `users` (Quản lý người dùng)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Bảng `students` (Thông tin sinh viên)
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    dob DATE NOT NULL,
    identity_card VARCHAR(20) UNIQUE,  -- CMND/CCCD
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,  -- Số điện thoại
    address VARCHAR(255),  -- Địa chỉ
    high_school VARCHAR(255),  -- Trường THPT
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Bảng `programs` (Thông tin các chương trình học)
CREATE TABLE programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,  -- Mã ngành
    name VARCHAR(255) NOT NULL,  -- Tên ngành học
    description TEXT,  -- Mô tả ngành học
    quota INT DEFAULT NULL,  -- Chỉ tiêu tuyển sinh (nếu có)
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Bảng `intakes` (Đợt tuyển sinh)
CREATE TABLE intakes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year YEAR NOT NULL,  -- Năm tuyển sinh (VD: 2026)
    name VARCHAR(100) NOT NULL,  -- Tên đợt tuyển sinh (VD: "Đợt 1")
    start_date DATE,  -- Ngày bắt đầu tuyển sinh
    end_date DATE,  -- Ngày kết thúc tuyển sinh
    note VARCHAR(255),  -- Ghi chú thêm về đợt tuyển sinh
    UNIQUE KEY uk_intakes_year_name (year, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Bảng `admission_methods` (Phương thức xét tuyển)
CREATE TABLE admission_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,  -- Mã phương thức xét tuyển (VD: 'THPT', 'HOCBA')
    name VARCHAR(100) NOT NULL  -- Tên phương thức xét tuyển (VD: "Xét điểm thi THPT")
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Bảng `subject_groups` (Tổ hợp môn học)
CREATE TABLE subject_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) NOT NULL UNIQUE,  -- Mã tổ hợp môn (VD: 'A00')
    descp VARCHAR(100) NOT NULL  -- Mô tả tổ hợp môn (VD: 'Toán, Lý, Hóa')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Bảng `applications` (Hồ sơ đăng ký)
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    applicant_id INT NOT NULL,  -- ID sinh viên (khóa ngoại)
    program_id INT NOT NULL,  -- ID chương trình học (khóa ngoại)
    intake_id INT NOT NULL,  -- ID đợt tuyển sinh (khóa ngoại)
    method_id INT NOT NULL,  -- Phương thức xét tuyển (khóa ngoại)
    subject_group_id INT NULL,  -- Tổ hợp môn học (nếu có)
    priority INT NOT NULL DEFAULT 1,  -- Thứ tự nguyện vọng (VD: 1, 2)
    status ENUM('submitted', 'under_review', 'accepted', 'rejected', 'cancelled') NOT NULL DEFAULT 'submitted',  -- Trạng thái hồ sơ
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,  -- Thời gian nộp hồ sơ
    decided_at DATETIME NULL,  -- Thời gian quyết định (chấp nhận/ từ chối)
    CONSTRAINT fk_app_applicant FOREIGN KEY (applicant_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_app_program FOREIGN KEY (program_id) REFERENCES programs(id),
    CONSTRAINT fk_app_intake FOREIGN KEY (intake_id) REFERENCES intakes(id),
    CONSTRAINT fk_app_method FOREIGN KEY (method_id) REFERENCES admission_methods(id),
    CONSTRAINT fk_app_group FOREIGN KEY (subject_group_id) REFERENCES subject_groups(id),
    KEY idx_applicant (applicant_id),
    KEY idx_program_intake (program_id, intake_id),
    KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Bảng `application_scores` (Điểm xét tuyển)
CREATE TABLE application_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,  -- ID hồ sơ (khóa ngoại)
    metric_code VARCHAR(30) NOT NULL,  -- Mã điểm (VD: 'TOAN', 'VAN', 'ANH')
    metric_label VARCHAR(100) NOT NULL,  -- Nhãn hiển thị (VD: 'Toán', 'Văn', 'Anh')
    value_decimal DECIMAL(5,2) NULL,  -- Điểm số (VD: 8.5)
    value_text VARCHAR(100) NULL,  -- Điểm học bạ hoặc kết quả khác (VD: 'Giỏi', '6.5 IELTS')
    CONSTRAINT fk_scores_app FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    KEY idx_app_metric (application_id, metric_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Bảng `application_documents` (Tài liệu minh chứng)
CREATE TABLE application_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,  -- ID hồ sơ (khóa ngoại)
    doc_type VARCHAR(30) NOT NULL,  -- Loại tài liệu (VD: 'HOCBA', 'CCCD')
    file_path VARCHAR(255) NOT NULL,  -- Đường dẫn tài liệu (tài liệu PDF, hình ảnh)
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_docs_app FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    KEY idx_app_doc (application_id, doc_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



INSERT INTO students (full_name, gender, dob, identity_card, email, phone, address, high_school)
VALUES 
('Nguyễn Xuân Phúc', 'male', '2000-01-01', '123456789', 'nguyenvana@gmail.com', '0912345678', 'Hà Nội, Việt Nam', 'Trường THPT A'),
('Nguyễn Thị Hảo Ngân', 'female', '2000-05-15', '987654321', 'tranthib@gmail.com', '0938765432', 'TP Hồ Chí Minh, Việt Nam', 'Trường THPT B'),
('Lê Minh Công', 'male', '1999-10-20', '112233445', 'leminhc@gmail.com', '0987654321', 'Đà Nẵng, Việt Nam', 'Trường THPT C');


INSERT INTO programs (code, name, description, quota)
VALUES 
('KT01', 'Kỹ thuật phần mềm', 'Chương trình đào tạo về phát triển phần mềm, kỹ thuật lập trình và hệ thống thông tin.', 200),
('KT02', 'Công nghệ thông tin', 'Chương trình đào tạo về mạng máy tính, bảo mật và cơ sở dữ liệu.', 150),
('QT01', 'Quản trị kinh doanh', 'Chương trình đào tạo về quản lý, chiến lược và marketing doanh nghiệp.', 100),
('TT01', 'Tiếp thị số', 'Chương trình đào tạo về marketing trực tuyến, SEO, và các công cụ quảng cáo trên internet.', 50);


INSERT INTO intakes (year, name, start_date, end_date, note)
VALUES 
(2026, 'Đợt 1', '2026-03-01', '2026-05-31', 'Tuyển sinh cho năm học 2026'),
(2026, 'Đợt 2', '2026-06-01', '2026-08-31', 'Tuyển sinh bổ sung');


INSERT INTO admission_methods (code, name)
VALUES 
('THPT', 'Xét điểm thi THPT'),
('HOCBA', 'Xét học bạ'),
('IELTS', 'Xét điểm IELTS');


INSERT INTO subject_groups (code, descp)
VALUES 
('A00', 'Toán, Lý, Hóa'),
('A01', 'Toán, Lý, Anh'),
('B00', 'Toán, Hóa, Sinh'),
('D01', 'Văn, Toán, Anh');

INSERT INTO applications (applicant_id, program_id, intake_id, method_id, subject_group_id, priority, status)
VALUES 
(1, 1, 1, 1, 1, 1, 'submitted'),
(2, 2, 1, 2, 2, 1, 'submitted'),
(3, 3, 2, 3, 3, 1, 'submitted');

INSERT INTO application_scores (application_id, metric_code, metric_label, value_decimal)
VALUES 
(1, 'TOAN', 'Điểm Toán', 8.5),
(1, 'LY', 'Điểm Lý', 7.5),
(1, 'HOA', 'Điểm Hóa', 9.0),
(2, 'TOAN', 'Điểm Toán', 7.0),
(2, 'LY', 'Điểm Lý', 8.0),
(2, 'ANH', 'Điểm Anh', 6.5),
(3, 'VAN', 'Điểm Văn', 8.0),
(3, 'TOAN', 'Điểm Toán', 7.5),
(3, 'ANH', 'Điểm Anh', 7.0);
