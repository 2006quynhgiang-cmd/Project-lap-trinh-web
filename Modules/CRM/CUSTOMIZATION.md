# Khai báo tùy chỉnh CRM

**Tuần 1 · Bản dự thảo để nhóm rà soát trước khi lập trình**  
Nhật Vy tổng hợp và tích hợp. Mã T1-A, T1-B, T1-C do nhóm đặt để theo dõi công việc. Tên bảng, quyền mới, đường dẫn và quy tắc chưa duyệt dưới đây là đề xuất. Chỉ đánh dấu hoàn tất khi có bằng chứng.

## 1. Phạm vi và người phụ trách

| Mã | Người và nhánh | Bàn giao tuần 1 sau khi chốt thiết kế | Các luồng phụ trách trong 6 tuần |
|---|---|---|---|
| T1-A | Quỳnh Giang · `feat/crm-leads` | Tổng hợp Use Case, phác danh sách, form, phân công và so sánh lead. Thiết kế migration và model Lead. Kiểm tra nguồn dữ liệu AI-02. | 01, phần hợp nhất của 05, 07 |
| T1-B | Ngọc Hân · `feat/crm-opportunities` | Tổng hợp sơ đồ quan hệ bảng (ERD), phác đánh giá và pipeline. Thiết kế migration và model Opportunity, StageHistory. Kiểm tra dữ liệu AI-01. | 02, 03, 06, tổng quan |
| T1-C | Nhật Vy · `feat/crm-activities` | Tổng hợp khai báo, menu, quyền, provider, route chung, seeder thử sau khi chốt quyền. Xin mẫu bàn giao Sales, kiểm tra PR và lưu kết quả. | 04, phần báo giá của 05, kiểm tra tích hợp 06–07 |

**Phạm vi PR tài liệu đầu tiên** — Chỉ thêm hồ sơ này. Chưa có thay đổi ứng dụng, database, cấu hình hoặc quyền. Mỗi PR code cập nhật lại phần liên quan, ghi rõ thay đổi thực tế và bằng chứng.

**Mốc cuối tuần 1** — Sau khi được duyệt, ghép khung chung và các bảng đã thống nhất. Chưa triển khai toàn bộ giao diện nghiệp vụ, bảng hoạt động, chuyển đổi, gộp hồ sơ, báo giá hay huấn luyện AI. Giữ dữ liệu `training_*` và đường dẫn thực hành riêng.

## 2. Căn cứ và truy vết

Đọc [hướng dẫn custom, mục 1–4 và 11](../../CUSTOMIZATION_GUIDE.md), [yêu cầu chung](../../REQUIREMENTS.md), đặc tả kiến trúc ERP.Core ở thư mục gốc, [yêu cầu CRM, mục 6 và 11–13](REQUIREMENTS.md), [hướng dẫn ví dụ](Examples/README.md), [nguồn tham khảo](../../REFERENCE_SOURCES.md), [hiện trạng](../../IMPLEMENTATION_AUDIT.md) và [chuẩn AI](../../AI_REQUIREMENTS_STANDARD.md).

Các nguồn dưới đây được trích theo hồ sơ CRM của giảng viên. Nhóm cần đối chiếu đúng mục và ghi bằng chứng trong PR trước khi áp dụng. Các quy tắc riêng của ERP.Core lấy từ mục 12–13. Không suy ra quyền duyệt hoặc ngưỡng từ tên phần mềm.

| Luồng và yêu cầu | Tham khảo và giới hạn áp dụng |
|---|---|
| CRM-FR-01 · CRM-MF-01 · CRM-AC-01 · CRM-RQ-CORE-01 | [Odoo 18: Create leads (from email or manually)](https://www.odoo.com/documentation/18.0/applications/sales/crm/acquire_leads/email_manual.html) — Tạo lead thủ công hoặc qua email. Chờ chốt nguồn, đồng ý liên hệ và phân công. |
| CRM-FR-02 · CRM-MF-02 · CRM-AC-02 · CRM-RQ-CORE-02 | [Odoo 18: Convert leads into opportunities](https://www.odoo.com/documentation/18.0/applications/sales/crm/acquire_leads/convert.html) — Chuyển lead thành cơ hội. Chờ xác nhận tiêu chí đủ điều kiện và nơi quản lý khách gốc. |
| CRM-FR-03 · CRM-MF-03 · CRM-AC-03 · CRM-RQ-CORE-03 | [Odoo 18: Assign leads with predictive lead scoring](https://www.odoo.com/documentation/18.0/applications/sales/crm/track_leads/lead_scoring.html) — Nguồn minh họa chấm điểm và phân công. Quy tắc chuyển giai đoạn, lý do thua và mở lại cần dẫn chứng riêng. |
| CRM-FR-04 · CRM-MF-04 · CRM-AC-04 · CRM-RQ-CORE-04 | [Odoo 18: Utilize activities for sales teams](https://www.odoo.com/documentation/18.0/applications/sales/crm/optimize/utilize_activities.html) — Lên lịch hoạt động bán hàng. Chốt múi giờ, quyền đọc ghi chú và nhắc việc. |
| CRM-FR-05 · CRM-MF-05 · CRM-AC-05 · CRM-RQ-CORE-05 | [Odoo 18: Create and send quotations](https://www.odoo.com/documentation/18.0/applications/sales/crm/acquire_leads/send_quotes.html) — Tham khảo lập và gửi báo giá. Chờ hợp đồng với Sales, nguồn cho quy tắc hợp nhất và người có quyền duyệt. |
| CRM-FR-06 · CRM-MF-06 · CRM-AC-06 · CRM-AI-01-RQ-01 đến 10 | [Odoo 18: Assign leads with predictive lead scoring](https://www.odoo.com/documentation/18.0/applications/sales/crm/track_leads/lead_scoring.html) — Tham khảo chấm điểm dự đoán. Nhóm tự huấn luyện, không tự chuyển trạng thái. |
| CRM-FR-07 · CRM-MF-07 · CRM-AC-07 · CRM-AI-02-RQ-01 đến 10 | [D365-DUP: Microsoft Dynamics 365 Sales — Enable duplicate lead detection](https://learn.microsoft.com/en-us/dynamics365/sales/enable-duplicate-lead-detection) — Tham khảo nhận diện lead trùng. Phiên bản Dynamics 365 cụ thể cần xác nhận. Người có quyền quyết định gộp. |

## 3. Khung web, quyền và dữ liệu

### T1-C · Phần dùng chung

- Giữ `GET /modules/crm` với tên `modules.crm.index` đang chuyển tới `/modules/crm/examples`. Giữ `ExampleRoutes::register`. Chỉ đổi đích khi tổng quan đã chạy.
- Vy quản lý `Routes/web.php`, đăng ký các file `Routes/leads.php`, `Routes/opportunities.php`, `Routes/activities.php`. Giang, Hân, Vy lần lượt phụ trách nội dung ba file. Dùng tiền tố URL `modules/crm`, tên `crm.` đúng một lần.
- Tạo `Providers/ModuleServiceProvider.php` để nạp view từ `Resources/views` với tên `crm` và migration từ `Database/Migrations`. Lõi đã quét provider. Dùng layout gốc, tạo `Resources/views/partials/nav.blade.php`. Menu dự kiến gồm Tổng quan, Lead, Cơ hội, Chăm sóc và Báo giá. Chỉ liên kết tới route đã tồn tại.
- Giữ middleware lõi `web`, `module.active:CRM` và bổ sung/giữ `auth`, `can:access CRM` cho route nghiệp vụ. Kiểm tra quyền phía máy chủ cho cả danh sách, bản ghi, thao tác và job. Lấy phạm vi doanh nghiệp và đội từ phiên đăng nhập cùng dữ liệu máy chủ.
- Đề xuất nhân viên kinh doanh thao tác trên hồ sơ được giao, quản lý phân công trong đội, nhân viên chăm sóc chỉ đọc dữ liệu cần thiết và cập nhật việc được giao. Chưa chốt ai được gộp, bàn giao, mở lại và xem ghi chú riêng. Mặc định từ chối khi thiếu quyền. Seeder chỉ tạo quyền đã duyệt và dữ liệu giả, chạy lại không nhân đôi. Không cấp quyền quản trị để vượt kiểm tra.

### Thiết kế bảng đề xuất

Dùng khóa chính `id`, thời điểm tạo/cập nhật, chỉ mục theo phạm vi và khóa liên kết. Chốt kiểu khóa, phạm vi doanh nghiệp, nơi sở hữu khách gốc và cách xử lý xóa trước khi tạo khóa ngoại. Không tự tạo bảng khách gốc hay sửa bảng Sales.

| Đợt | Bảng và người | Dữ liệu, ràng buộc |
|---|---|---|
| T1-A | `crm_leads` · Giang | Phạm vi, source, source_id, name, email, phone, company, demand, consent, owner_id, team_id, first_contact_due_at, status, version. Unique theo phạm vi + nguồn + định danh nguồn. Chốt trường hợp nhập tay thiếu ID. Email chung chỉ cảnh báo. |
| T1-B | `crm_opportunities` · Hân | Phạm vi, lead_id, customer_id, owner_id, stage, expected_value dạng decimal, currency, probability, expected_close_date, next_step, version. Index theo người và giai đoạn. Khóa chống chuyển đổi lặp theo yêu cầu nguồn. |
| T1-B | `crm_stage_histories` · Hân | opportunity_id, giai đoạn cũ/mới, actor_id, thời điểm, lý do và phiên bản. Ghi lịch sử cùng giao dịch đổi giai đoạn. |
| Tuần 2 | `crm_activities` · Vy | customer_id, opportunity_id nếu có, type, assignee_id, due_at, timezone, mục tiêu, ghi chú, status, result, version. Index người thực hiện + hạn. Ghi lịch sử với lý do. |
| Tuần 3–4 | `crm_sales_handoffs` · Vy | customer_id, opportunity_id, source_version, request_id duy nhất, nhu cầu, trạng thái, quote_id, lỗi. Sales sở hữu báo giá. |
| Tuần 4 | `crm_merge_proposals` · Giang | Hai hồ sơ, phiên bản, hồ sơ giữ lại, liên kết chịu ảnh hưởng, trạng thái, người duyệt và lý do. Giữ tham chiếu cũ để truy vết. |

## 4. Hợp đồng web dự kiến cho các PR chức năng

Các đường dẫn dưới đây nối sau `/modules/crm`. Tên route là đề xuất. GET trả giao diện Blade, ghi thành công chuyển về trang kết quả, tác vụ nền trả mã theo dõi. Form dùng CSRF. Với JSON, lỗi dữ liệu trả 422, thiếu quyền 403, không tìm thấy hoặc ngoài phạm vi 404, phiên bản cũ 409. Form web hiển thị lỗi nhập liệu. Kiểm tra lại quy ước của lõi khi hiện thực.

| Người | Method, đường dẫn và tên route | Đầu vào → kết quả |
|---|---|---|
| Giang | GET /leads · crm.leads.index, POST /leads · crm.leads.store | Bộ lọc → danh sách theo quyền. Nguồn, liên hệ, consent, người phụ trách → lead hoặc cảnh báo trùng. |
| Giang | GET /merges/{proposal} · crm.merges.show, POST /merges/{proposal}/approve · crm.merges.approve | Mã đề xuất → xem trước. Phiên bản và quyết định → hợp nhất có nhật ký sau khi kiểm tra quyền. |
| Hân | POST /leads/{lead}/qualification · crm.leads.qualify, POST /leads/{lead}/convert · crm.leads.convert | Đánh giá, căn cứ, version và khóa yêu cầu → quyết định, khách và cơ hội có nguồn. |
| Hân | GET /opportunities · crm.opportunities.index, PATCH /opportunities/{opportunity}/stage · crm.opportunities.stage | Bộ lọc → pipeline. Giai đoạn, lý do, version → cập nhật và lịch sử. |
| Hân | GET /overview · crm.overview | Phạm vi được phép → tổng hợp lead, cơ hội theo tiền tệ và việc đến hạn. |
| Vy | GET /activities · crm.activities.index, POST /activities · crm.activities.store, PATCH /activities/{activity} · crm.activities.update | Khách, người nhận, giờ và múi giờ → lịch. Trạng thái, version, kết quả hoặc lý do → lịch sử cập nhật. |
| Vy | POST /opportunities/{opportunity}/handoffs · crm.handoffs.store, GET /handoffs · crm.handoffs.index, POST /handoffs/{handoff}/retry · crm.handoffs.retry | Cơ hội, khách, version, request_id → trạng thái và mã báo giá khi Sales xác nhận. Tra cứu trước khi thử lại. |

## 5. Dịch vụ, cấu hình và tích hợp

- Tuần 1 chưa đề xuất biến môi trường, thư viện hay queue mới. Giữ queue thực hành `examples` riêng. Không đưa khóa, mật khẩu, dữ liệu thật, file cấu hình máy cá nhân hay trọng số lớn vào Git.
- ConversionService, StageService và MergeService dự kiến kiểm tra quyền, phiên bản và ghi trong giao dịch. Nếu gộp thất bại, hoàn tác toàn bộ thay đổi liên kết. Cùng yêu cầu gửi lại phải trả về kết quả đã có.
- ActivityService ghi lịch và kết quả. SendActivityReminder dùng khóa duy nhất theo hoạt động + lần nhắc + phiên bản lịch. Kiểm tra lại quyền, module và lịch trước khi gửi. Đến hạn chỉ nhắc việc.
- Vy xin Sales xác nhận trường bắt buộc, cách tra cứu theo request_id, phản hồi thành công/thất bại, quyền gọi và retry. Khi mất kết nối, tra cứu kết quả trước khi gửi lại cùng khóa. Chưa có hợp đồng thì chỉ thử bằng dữ liệu giả.
- Trước PR chạy nền, chốt tên queue, timeout, số lần thử, khoảng chờ và nơi theo dõi lỗi với người vận hành. Chỉ thử lại lỗi tạm thời, lưu trạng thái thất bại. Không tự đặt thông số chưa duyệt.

## 6. Hai chức năng AI và mốc duyệt G0

Tuần 1 cần xác nhận quyền sử dụng dữ liệu, nhãn, cách tách tập, chỉ số và ngưỡng theo mục 5 chuẩn AI. Nếu thiếu nguồn, báo giảng viên và ghi rõ phần bị chặn. Dữ liệu ví dụ chỉ dùng kiểm thử ứng dụng.

| Chủ trì | Dữ liệu và cách học dự kiến | Đánh giá |
|---|---|---|
| Hân · CRM-AI-01 | Ít nhất 2.000 đối tượng độc lập. Chỉ dùng thông tin có trước thời điểm chấm. Nhãn thắng/thua sau cửa sổ đã chốt. Chia theo thời gian và đối tượng. Huấn luyện phân loại kết hợp bảng và nội dung nhu cầu, hiệu chỉnh xác suất. | Classification. So với Naive Bayes và logistic regression. Trả xác suất, thời điểm, mức tin cậy, yếu tố chính. Thiếu dữ liệu thì từ chối dự đoán. |
| Giang · CRM-AI-02 | Ít nhất 500 ngữ cảnh, 2.000 ứng viên, 5.000 cặp có nhãn, 100 ngữ cảnh test và 30% cặp âm khó. Tách theo thực thể. Tạo ứng viên, học phân loại cặp và xếp hạng lại. | Ranking / semantic search. So với email/điện thoại chính xác và Jaro-Winkler hoặc luật mờ có trọng số. Hiện ứng viên và trường khác nhau để người có quyền duyệt. |

Mỗi chức năng tự huấn luyện và chạy nội bộ, kiểm tra không gọi API bên thứ ba. Lưu mã train, seed, phiên bản dữ liệu/model, checkpoint, checksum, hai thí nghiệm loại bỏ thành phần, khoảng tin cậy, kết quả theo nhóm, ít nhất 30 ca tích hợp và phân tích ít nhất 20 lỗi model. Vy kiểm tra quyền, phiên bản nguồn, chấp nhận/từ chối và tình huống model ngừng chạy. Đối chiếu đủ 10 RQ mỗi chức năng trước nghiệm thu.

## 7. Kiểm thử và bằng chứng

**Đã quan sát trên máy Vy** — Đăng nhập, mở CRM, bản nháp mẫu cho kết quả “Đạt kiểm tra mẫu”. Vy thử email trùng và nhận “Cần xem lại”. Đây chỉ là kiểm tra ví dụ của thầy. Chưa nghiệm thu AC nào của code nhóm.

| Mã | Ca thử và kết quả kỳ vọng | Kết quả thực tế |
|---|---|---|
| CRM-AC-01 | Gửi cùng nguồn và ID hai lần chỉ có một lead. Email dùng chung cần xem lại. | Chưa chạy |
| CRM-AC-02 | Chuyển cùng lead hai lần không nhân đôi khách/cơ hội. Điểm cao không thay điều kiện bắt buộc. | Chưa chạy |
| CRM-AC-03 | Hai người đổi cùng phiên bản, phát hiện xung đột và lưu được người, lúc, lý do của lần hợp lệ. | Chưa chạy |
| CRM-AC-04 | Chạy nhắc hai lần không sinh việc trùng, không tự hoàn tất. Người ngoài đội không đọc được ghi chú riêng. | Chưa chạy |
| CRM-AC-05 | Gửi lại chỉ có một báo giá. Sau gộp vẫn truy ra khách, lịch hẹn, báo giá và nguồn. | Chưa chạy |
| CRM-AC-06 | Kiểm đủ AI-01-RQ-01 đến 10, kiểm tra rò rỉ dữ liệu tương lai, ngưỡng G0 và quyền sử dụng kết quả. | Chưa chạy |
| CRM-AC-07 | Kiểm đủ AI-02-RQ-01 đến 10, thử tên khác dấu, email chung, hai người cùng tên, ngưỡng G0 và quyền duyệt. | Chưa chạy |

## 8. Triển khai, kiểm tra và khôi phục

1. PR tài liệu chỉ cần kiểm tra đường dẫn và Markdown. Nếu cần sửa, gửi commit chỉnh tài liệu. Không chạy migration cho PR này.
2. Với PR code, ghi commit gốc, sao lưu database thử và kiểm tra phục hồi trước khi nâng cấp. Dùng migration mới, kiểm tra thứ tự Lead → Opportunity → StageHistory. Không chỉnh migration dùng chung đã chạy. Chưa có kế hoạch chuyển dữ liệu cũ, cần rà soát trước khi áp dụng lên bản có dữ liệu.
3. Trong môi trường Docker thử riêng, kiểm tra lệnh dưới đây. Chỉ chạy migration sau khi xem danh sách và duyệt ảnh hưởng. Chạy seeder thử đã duyệt riêng, kiểm tra lần hai không phát sinh bản sao.

```powershell
docker compose --profile mysql exec app php artisan route:list --path=modules/crm
docker compose --profile mysql exec app php artisan migrate:status
docker compose --profile mysql exec app php artisan migrate --pretend
```

4. Thử đăng nhập, mở CRM và /modules/crm/examples, kiểm tra menu và quyền truy cập trực tiếp bằng tài khoản trong/ngoài phạm vi. Thử tắt module trên môi trường cô lập, xác nhận chặn route và job, bật lại. Ghi commit, lệnh, kết quả và người thử vào PR.
5. Nếu có lỗi, dừng tích hợp, tạm ngừng job liên quan, quay lại bản code tương thích. Chỉ đảo migration mới khi đã kiểm tra không mất dữ liệu. Nếu không an toàn, phục hồi từ bản sao đã kiểm chứng hoặc dùng migration sửa tiến. Kiểm tra lại đăng nhập, dữ liệu, route và hàng đợi.

## 9. Xác nhận trước khi code và bàn giao

- [ ] Giang xác nhận đã đọc tài liệu bắt buộc, kiểm tra T1-A và ghi nguồn dữ liệu AI-02.
- [ ] Hân xác nhận đã đọc tài liệu bắt buộc, kiểm tra T1-B và ghi nguồn dữ liệu AI-01.
- [ ] Vy xác nhận đã đọc tài liệu bắt buộc, kiểm tra T1-C, quyền GitHub, đầu mối Sales và nhánh nộp bài.
- [ ] Nhóm chốt phạm vi dữ liệu, khóa, quyền và chủ sở hữu hồ sơ khách. Ghi người duyệt, ngày, bằng chứng và các nội dung còn chờ.
- [ ] G0 cho từng AI có xác nhận nguồn, nhãn, chỉ số, ngưỡng và cách đánh giá trước khi huấn luyện.
- [ ] Người đọc chéo PR của Vy dự kiến là Giang và Hân. Vy kiểm tra PR thành viên và tích hợp vào main của nhóm khi đủ điều kiện.
- [ ] Ghi liên kết PR, commit, kết quả thử, phần còn thiếu và biên nhận tuần 1. Chỉ nộp vào đích giảng viên đã chỉ định.

| Mục cần cập nhật | Người ghi | Bằng chứng |
|---|---|---|
| PR khai báo và nhận xét | Vy | Chờ tạo PR |
| Thiết kế, nguồn và quyền | Cả nhóm | Chờ xác nhận |
| Hợp đồng Sales và khách gốc | Vy và Hân | Chờ phản hồi |
| Duyệt G0 và dữ liệu AI | Giang và Hân | Chờ xác nhận |
| Bản tích hợp, kiểm thử, nộp tuần 1 | Vy | Chưa nộp |
