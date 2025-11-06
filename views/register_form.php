<?php
// views/register_form.php
require_once '../functions/admission_functions.php';

$programs = getPrograms();
$intakes = getIntakes();
$methods = getAdmissionMethods(); 
$subject_groups = getSubjectGroups();
?>

<?php
$page_title = 'Đăng ký tuyển sinh - College';
$body_class = 'register-page';
include('../includes/header.php');
?>

<style>
.register-page {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8eef3 100%);
    min-height: 100vh;
    padding: 60px 0;
}

.register-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 20px;
}

.register-hero {
    text-align: center;
    margin-bottom: 50px;
    animation: fadeInDown 0.6s ease;
}

.register-hero h1 {
    font-size: 2.5rem;
    color: #0a5373;
    margin-bottom: 15px;
    font-weight: 700;
}

.register-hero p {
    font-size: 1.1rem;
    color: #666;
    max-width: 650px;
    margin: 0 auto;
    line-height: 1.6;
}

.register-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
    padding: 50px;
    animation: fadeInUp 0.6s ease;
}

.register-card form h3 {
    font-size: 1.4rem;
    color: #0a5373;
    margin: 0 0 30px 0;
    padding-bottom: 15px;
    border-bottom: 3px solid #f0f0f0;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.register-card form h3::before {
    content: '';
    width: 5px;
    height: 28px;
    background: linear-gradient(135deg, #0a5373, #0d6c8f);
    border-radius: 3px;
}

.register-card form h3:not(:first-of-type) {
    margin-top: 50px;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    font-size: 0.95rem;
    color: #333;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-control {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fafafa;
    font-family: inherit;
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: #0a5373;
    background: white;
    box-shadow: 0 0 0 4px rgba(10, 83, 115, 0.1);
}

.form-control:hover {
    border-color: #0a5373;
}

select.form-control {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L6 6L11 1' stroke='%230a5373' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 18px center;
    padding-right: 45px;
}

input[type="file"].form-control {
    padding: 12px 18px;
    cursor: pointer;
}

input[type="file"].form-control::file-selector-button {
    padding: 8px 20px;
    border: none;
    background: linear-gradient(135deg, #0a5373, #0d6c8f);
    color: white;
    border-radius: 6px;
    cursor: pointer;
    margin-right: 15px;
    font-weight: 500;
    transition: all 0.3s ease;
}

input[type="file"].form-control::file-selector-button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(10, 83, 115, 0.3);
}

/* Grid layout for form fields */
.form-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}

.form-row .form-group {
    margin-bottom: 0;
}

.btn-primary {
    background: linear-gradient(135deg, #0a5373 0%, #0d6c8f 100%);
    color: white;
    padding: 16px 60px;
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(10, 83, 115, 0.3);
    letter-spacing: 0.5px;
    display: block;
    margin: 40px auto 0;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(10, 83, 115, 0.4);
}

.btn-primary:active {
    transform: translateY(0);
}

/* Section animations */
#subject-group-section,
#ielts-section {
    animation: slideDown 0.4s ease;
    overflow: hidden;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        max-height: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        max-height: 1000px;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .register-card {
        padding: 30px 20px;
    }
    
    .register-hero h1 {
        font-size: 2rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .form-row .form-group {
        margin-bottom: 25px;
    }
    
    .register-card form h3 {
        font-size: 1.2rem;
    }
}

@media (max-width: 480px) {
    .register-page {
        padding: 30px 0;
    }
    
    .register-hero {
        margin-bottom: 30px;
    }
    
    .btn-primary {
        width: 100%;
        padding: 14px 30px;
    }
}
</style>

<div class="register-wrapper">
    <div class="register-hero">
        <h1>Đăng ký tuyển sinh</h1>
        <p>Điền đầy đủ thông tin dưới đây để hoàn tất hồ sơ đăng ký xét tuyển của bạn. Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.</p>
    </div>

    <div class="register-card">
        <form action="/College/handle/process_register.php" method="post" enctype="multipart/form-data">
            <h3>Thông tin cá nhân</h3>
            
            <div class="form-group">
                <label for="full_name">Họ và tên <span style="color: #e74c3c;">*</span></label>
                <input type="text" name="full_name" id="full_name" class="form-control" placeholder="Nhập họ và tên đầy đủ" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="gender">Giới tính <span style="color: #e74c3c;">*</span></label>
                    <select name="gender" id="gender" class="form-control" required>
                        <option value="">Chọn giới tính</option>
                        <option value="male">Nam</option>
                        <option value="female">Nữ</option>
                        <option value="other">Khác</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="dob">Ngày sinh <span style="color: #e74c3c;">*</span></label>
                    <input type="date" name="dob" id="dob" class="form-control" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="identity_card">Số CCCD/CMND <span style="color: #e74c3c;">*</span></label>
                    <input type="text" name="identity_card" id="identity_card" class="form-control" placeholder="Nhập số CCCD/CMND" required>
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="text" name="phone" id="phone" class="form-control" placeholder="0xxxxxxxxx">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email <span style="color: #e74c3c;">*</span></label>
                <input type="email" name="email" id="email" class="form-control" placeholder="example@email.com" required>
            </div>

            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <input type="text" name="address" id="address" class="form-control" placeholder="Nhập địa chỉ hiện tại">
            </div>

            <div class="form-group">
                <label for="high_school">Trường THPT</label>
                <input type="text" name="high_school" id="high_school" class="form-control" placeholder="Nhập tên trường THPT">
            </div>

            <h3>Thông tin đăng ký xét tuyển</h3>
            
            <div class="form-group">
                <label for="program_id">Ngành học <span style="color: #e74c3c;">*</span></label>
                <select name="program_id" id="program_id" class="form-control" required>
                    <option value="">Chọn ngành học</option>
                    <?php foreach ($programs as $program): ?>
                        <option value="<?= $program['id'] ?>"><?= $program['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="intake_id">Đợt tuyển sinh <span style="color: #e74c3c;">*</span></label>
                    <select name="intake_id" id="intake_id" class="form-control" required>
                        <option value="">Chọn đợt tuyển sinh</option>
                        <?php foreach ($intakes as $intake): ?>
                            <option value="<?= $intake['id'] ?>"><?= $intake['year'] ?> - <?= $intake['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="method_id">Phương thức xét tuyển <span style="color: #e74c3c;">*</span></label>
                    <select name="method_id" id="method_id" class="form-control" required>
                        <option value="">Chọn phương thức</option>
                        <?php 
                            foreach ($methods as $method):
                                $code = strtoupper($method['code']);
                                if ($code === 'HOCBA' || $code === 'IELTS'):
                        ?>
                            <option value="<?= $method['id'] ?>" data-code="<?= $code ?>"><?= $method['name'] ?></option>
                        <?php 
                                endif;
                            endforeach;
                        ?>
                    </select>
                </div>
            </div>

            <div id="subject-group-section" style="display:none;">
                <div class="form-group">
                    <label for="subject_group_id">Tổ hợp môn</label>
                    <select name="subject_group_id" id="subject_group_id" class="form-control">
                        <option value="">Chọn tổ hợp môn</option>
                        <?php foreach ($subject_groups as $group): ?>
                            <option value="<?= $group['id'] ?>"><?= $group['descp'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="subject-scores" style="display:none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="math_score">Điểm môn Toán</label>
                            <input type="number" step="0.01" name="math_score" id="math_score" class="form-control" placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label for="subject_score_2">Điểm môn thứ 2</label>
                            <input type="number" step="0.01" name="subject_score_2" id="subject_score_2" class="form-control" placeholder="0.00">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject_score_3">Điểm môn thứ 3</label>
                        <input type="number" step="0.01" name="subject_score_3" id="subject_score_3" class="form-control" placeholder="0.00">
                    </div>
                </div>
            </div>

            <div id="ielts-section" style="display:none;">
                <div class="form-group">
                    <label for="ielts_file">Tải lên chứng chỉ IELTS</label>
                    <input type="file" name="ielts_file" id="ielts_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <small style="color: #888; display: block; margin-top: 8px;">Định dạng: PDF, JPG, PNG (Tối đa 5MB)</small>
                </div>
            </div>

            <button type="submit" class="btn-primary">Nộp hồ sơ đăng ký</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('method_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const methodCode = selectedOption.getAttribute('data-code');

        const subjectGroupSection = document.getElementById('subject-group-section');
        const subjectScores = document.getElementById('subject-scores');
        const ieltsSection = document.getElementById('ielts-section');

        // Ẩn tất cả
        subjectGroupSection.style.display = 'none';
        subjectScores.style.display = 'none';
        ieltsSection.style.display = 'none';

        if (methodCode === 'HOCBA') {
            subjectGroupSection.style.display = 'block';
            subjectScores.style.display = 'block';
        } else if (methodCode === 'IELTS') {
            ieltsSection.style.display = 'block';
        }
    });
</script>

<?php include('../includes/footer.php'); ?>