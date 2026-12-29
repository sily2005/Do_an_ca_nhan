<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('trang đăng nhập hiển thị đúng giao diện và nút kiểm thử nhanh', function () {
    $response = $this->get('/login');

    $response->assertOk()
        ->assertSee('Đăng nhập hệ thống')
        ->assertSee('Điền tài khoản Admin')
        ->assertSee('Điền tài khoản Học viên');
});

test('trang đăng ký hiển thị đúng giao diện tiếng Việt', function () {
    $response = $this->get('/register');

    $response->assertOk()
        ->assertSee('Đăng ký tài khoản Học viên');
});

test('admin đăng nhập thành công được điều hướng sang trang quản trị', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('12345678'),
        'role' => 'admin',
        'is_active' => true,
    ]);

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => '12345678',
    ]);

    $this->assertAuthenticatedAs($admin);
    $response->assertRedirect('/admin/dashboard');
});

test('học viên đăng nhập thành công được điều hướng sang trang chủ', function () {
    $user = User::factory()->create([
        'email' => 'student@example.com',
        'password' => Hash::make('12345678'),
        'role' => 'user',
        'is_active' => true,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => '12345678',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect('/');
});

test('đăng nhập sai mật khẩu hiển thị lỗi tiếng Việt và không xác thực', function () {
    $user = User::factory()->create([
        'password' => Hash::make('12345678'),
        'role' => 'user',
        'is_active' => true,
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'sai-mat-khau',
    ]);

    $this->assertGuest();
    $response->assertRedirect('/login')
        ->assertSessionHasErrors('email');
});

test('tài khoản bị khóa không thể đăng nhập và nhận thông báo lỗi', function () {
    $lockedUser = User::factory()->create([
        'password' => Hash::make('12345678'),
        'role' => 'user',
        'is_active' => false,
    ]);

    $response = $this->post('/login', [
        'email' => $lockedUser->email,
        'password' => '12345678',
    ]);

    $this->assertGuest();
    $response->assertRedirect('/login')
        ->assertSessionHas('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
});

test('middleware active tự động đăng xuất tài khoản bị khóa khi đang đăng nhập', function () {
    $lockedUser = User::factory()->create([
        'role' => 'user',
        'is_active' => false,
    ]);

    $response = $this->actingAs($lockedUser)->get('/');

    $this->assertGuest();
    $response->assertRedirect('/login')
        ->assertSessionHas('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
});

test('học viên thường không thể truy cập trang quản trị và bị chuyển về trang chủ', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertRedirect('/')
        ->assertSessionHas('error', 'Bạn không có quyền truy cập vào trang quản trị.');
});

test('admin đang hoạt động truy cập thành công trang quản trị', function () {
    $admin = User::factory()->create([
        'name' => 'Quản trị viên',
        'role' => 'admin',
        'is_active' => true,
    ]);

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk()
        ->assertSee('Trang Quản trị viên')
        ->assertSee('Quản trị viên');
});

test('học viên mới đăng ký thành công được gán role user và tự động đăng nhập', function () {
    $response = $this->post('/register', [
        'name' => 'Trần Minh Anh',
        'email' => 'minhanh@example.com',
        'password' => '12345678',
        'password_confirmation' => '12345678',
    ]);

    $response->assertRedirect('/');
    $this->assertAuthenticated();

    $user = User::where('email', 'minhanh@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->role)->toBe('user')
        ->and($user->is_active)->toBeTrue();
});

test('đăng ký kiểm tra validate tiếng Việt khi dữ liệu không hợp lệ', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $response = $this->from('/register')->post('/register', [
        'name' => '',
        'email' => 'taken@example.com',
        'password' => '123',
        'password_confirmation' => '456',
    ]);

    $this->assertGuest();
    $response->assertRedirect('/register')
        ->assertSessionHasErrors(['name', 'email', 'password']);
});

test('người dùng đăng xuất an toàn và chuyển về trang đăng nhập', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/login');
});
