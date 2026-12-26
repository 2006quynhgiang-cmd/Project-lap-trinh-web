## 1. Mục tiêu

Xây dựng chức năng quản lý Lead trong phân hệ CRM, hỗ trợ nhân viên và quản lý tiếp nhận, lưu trữ, theo dõi và phân công khách hàng tiềm năng.

Hệ thống cần đảm bảo:
- Lưu thông tin liên hệ tối thiểu của Lead.
- Ghi nhận nguồn tiếp nhận Lead.
- Lưu thông tin đồng ý liên hệ (consent).
- Xác định nhân viên hoặc nhóm chịu trách nhiệm.
- Kiểm tra Lead trùng lặp trước khi tạo.
- Tránh tạo nhiều bản ghi khi gửi cùng một yêu cầu nhiều lần.
- Theo dõi thời hạn liên hệ đầu tiên.

## 2. Phạm vi chức năng

### 2.1. Chức năng chính

1. Thêm Lead mới.
2. Xem danh sách Lead.
3. Xem thông tin chi tiết Lead.
4. Tìm kiếm Lead.
5. Cập nhật thông tin Lead.
6. Kiểm tra Lead trùng lặp.
7. Phân công Lead cho nhân viên hoặc nhóm.
8. Theo dõi trạng thái Lead.
9. Theo dõi thời hạn liên hệ đầu tiên.

### 2.2. Ngoài phạm vi

- Giao diện dành cho khách hàng tự đăng ký.
- Quản lý giao dịch và thanh toán.
- Quản lý báo giá.
- Tự động hợp nhất Lead trùng.
- Huấn luyện mô hình AI-02.
- Quản lý toàn bộ hồ sơ khách hàng sau chuyển đổi.

## 3. Đối tượng sử dụng (Actors)

### 3.1. Nhân viên (Employee)

- Tiếp nhận Lead.
- Thêm Lead mới.
- Xem danh sách Lead trong phạm vi được phép.
- Xem chi tiết Lead.
- Cập nhật thông tin Lead.
- Theo dõi Lead được giao.

### 3.2. Quản lý (Manager)

- Thực hiện các chức năng được cấp quyền.
- Theo dõi Lead thuộc phạm vi quản lý.
- Phân công Lead cho nhân viên hoặc nhóm.
- Theo dõi tình hình tiếp nhận và xử lý Lead.

**Lưu ý:** Quyền cụ thể của từng vai trò cần đối chiếu với cấu hình phân quyền của hệ thống trước khi triển khai.

## 4. Quy trình xử lý Lead

### 4.1. Luồng chính

1. Nhân viên hoặc quản lý tiếp nhận thông tin Lead.
2. Hệ thống kiểm tra các trường thông tin bắt buộc.
3. Hệ thống chuẩn hóa và kiểm tra dấu hiệu trùng lặp.
4. Nếu có dấu hiệu trùng, hệ thống hiển thị cảnh báo để kiểm tra.
5. Nếu thông tin hợp lệ, hệ thống xác định nguồn và người hoặc nhóm phụ trách.
6. Hệ thống lưu thông tin Lead.
7. Hệ thống ghi nhận thời hạn liên hệ đầu tiên.
8. Hệ thống thông báo cho người nhận Lead.

### 4.2. Luồng ngoại lệ

- Thiếu thông tin bắt buộc: Không cho lưu và thông báo lỗi.
- Lead có dấu hiệu trùng: Chuyển sang trạng thái cần kiểm tra.
- Yêu cầu gửi lại: Không tạo thêm bản ghi nếu cùng một yêu cầu đã được xử lý.
- Không có quyền: Từ chối thao tác.
- Lỗi lưu dữ liệu: Thông báo lỗi và không lưu dữ liệu không hoàn chỉnh.

## 5. Thiết kế cơ sở dữ liệu

### 5.1. Bảng crm_leads

Bảng lưu trữ thông tin khách hàng tiềm năng.

| Tên trường | Kiểu dữ liệu dự kiến | Mô tả |
|---|---|---|
| id | BIGINT | Khóa chính |
| source | VARCHAR | Nguồn tiếp nhận Lead |
| source_id | VARCHAR | Mã Lead từ nguồn bên ngoài (nếu có) |
| name | VARCHAR | Họ tên người liên hệ |
| email | VARCHAR | Email |
| phone | VARCHAR | Số điện thoại |
| company | VARCHAR | Tên công ty |
| demand | TEXT | Nhu cầu của khách hàng |
| consent | BOOLEAN | Trạng thái đồng ý liên hệ |
| owner_id | BIGINT | ID nhân viên phụ trách |
| team_id | BIGINT | ID nhóm phụ trách |
| first_contact_due_at | TIMESTAMP | Hạn liên hệ đầu tiên |
| status | VARCHAR | Trạng thái Lead |
| version | INTEGER | Phiên bản dữ liệu |
| created_at | TIMESTAMP | Thời điểm tạo |
| updated_at | TIMESTAMP | Thời điểm cập nhật |

### 5.2. Ràng buộc dữ liệu

- `id` là khóa chính.
- `owner_id` tham chiếu đến người dùng phụ trách.
- `team_id` tham chiếu đến nhóm phụ trách.
- Email được chuẩn hóa trước khi kiểm tra trùng.
- Không tự động gộp Lead chỉ vì trùng email.
- Kiểm tra tính duy nhất của yêu cầu tiếp nhận.
- Sử dụng `version` để hỗ trợ kiểm soát cập nhật đồng thời.
- Các trường nguồn và thông tin liên hệ cần được kiểm tra trước khi lưu.

### 5.3. Quan hệ dữ liệu

- Một nhân viên có thể phụ trách nhiều Lead.