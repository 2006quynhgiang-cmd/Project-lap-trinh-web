<?php

namespace Modules\CRM\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use RuntimeException;

final class CrmPermissionSeeder extends Seeder
{
    // Tên role và email dành riêng cho kiểm thử trên máy cá nhân.
    private const LAB = [
        'E' => ['crm_lab_sales_rep', 'CRM Lab Sales', 'crm.lab.sales@erp.test'],
        'F' => ['crm_lab_sales_manager', 'CRM Lab Manager', 'crm.lab.manager@erp.test'],
        'G' => ['crm_lab_customer_care', 'CRM Lab Care', 'crm.lab.care@erp.test'],
    ];

    public function run(): void
    {
        if (!app()->environment(['local','testing']) || !$this->command) {
            throw new RuntimeException('Chỉ chạy bằng Artisan trong local hoặc testing.');
        }
        $file = base_path('Modules/CRM/Docs/CRM_Permission_Matrix.xlsx');
        $this->command->line($file.' | SHA256 '.hash_file('sha256', $file));
        $matrix = (new CrmMatrixReader())->read($file);
        $this->command->info(count($matrix).' mã quyền CRM');
        $grants = [];
        foreach (self::LAB as $col => [$roleName, $name, $email]) {
            $grants[$col] = ['access CRM'];
            foreach ($matrix as $code => $row) {
                if ($row[$col] === 'có') $grants[$col][] = $code;
            }
            $this->command->info("$col | $roleName | $email");
            $n = array_count_values(array_column($matrix, $col));
            $this->command->line(sprintf("Có %d | Không %d | Chờ duyệt %d | Tổng gồm access CRM %d",
                $n['có'] ?? 0, $n['không'] ?? 0, $n['chờ duyệt'] ?? 0, count($grants[$col])));
            $this->command->line(implode(', ', $grants[$col]));
        }
        if (getenv('CRM_LAB_APPLY') !== '1') {
            $this->command->info('Chỉ xem trước. Chưa ghi vào database.');
            return;
        }

        $cache = app(PermissionRegistrar::class);
        $cache->forgetCachedPermissions();
        try {
            $passwords = [];
            foreach (self::LAB as $col => [$roleName, $name, $email]) {
                if (User::where('email', $email)->exists()) continue;
                $password = $this->command->secret("Đặt mật khẩu thử riêng cho $email (ít nhất 12 ký tự)", false);
                if (!is_string($password) || mb_strlen($password) < 12) {
                    throw new RuntimeException('Mật khẩu quá ngắn. Chưa ghi dữ liệu.');
                }
                $passwords[$col] = Hash::make($password);
            }

            DB::transaction(function () use ($grants, $passwords) {
                Permission::findByName('access CRM', 'web');
                foreach (self::LAB as $col => [$roleName, $name, $email]) {
                    $user = User::where('email', $email)->first();
                    $role = Role::where(['name'=>$roleName,'guard_name'=>'web'])->first();
                    // Chỉ cập nhật đúng cặp user/role riêng mà lần chạy trước đã tạo.
                    if ($user || $role) {
                        if (!$user || !$role || $user->name !== $name || $user->is_super_admin ||
                            $user->roles()->count() !== 1 || !$user->hasRole($role) ||
                            $user->permissions()->exists() || $role->users()->count() !== 1 ||
                            DB::table('training_students')->where('user_id', $user->id)->exists()) {
                            throw new RuntimeException("Email hoặc role đã được dùng ngoài bộ thử: $email. Dừng và hoàn tác.");
                        }
                    } else {
                        $user = User::create(['name'=>$name, 'email'=>$email,
                            'password'=>$passwords[$col], 'is_super_admin'=>false]);
                        $role = Role::create(['name'=>$roleName, 'guard_name'=>'web']);
                        $user->assignRole($role);
                    }
                    $permissions = [];
                    foreach ($grants[$col] as $code) {
                        $permissions[] = Permission::findOrCreate($code, 'web');
                    }
                    // Đồng bộ trên role thử để thu hồi cả quyền đã chuyển sang Không hoặc Chờ duyệt.
                    $role->syncPermissions($permissions);
                    $actual = $user->fresh()->getAllPermissions()->pluck('name')->sort(SORT_STRING)->values()->all();
                    $expected = $grants[$col];
                    sort($expected, SORT_STRING);
                    if ($actual !== $expected) throw new RuntimeException("Quyền sai ở $email. Hoàn tác.");
                }
            });
        } finally {
            $cache->forgetCachedPermissions();
        }
        $this->command->info('Đã đối chiếu ba tài khoản thử với bảng quyền. Không đổi tài khoản SV.');
    }
}
