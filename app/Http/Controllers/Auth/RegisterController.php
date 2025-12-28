<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // ฟังก์ชันรับข้อมูลจากฟอร์มสมัครสมาชิก
    public function register(Request $request)
    {
        // 1. ตรวจสอบความถูกต้องของข้อมูล (Validation)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', // ห้ามใช้อีเมลซ้ำ
            'password' => 'required|string|min:8|confirmed', // password_confirmation ต้องตรงกัน
        ], [
            // ข้อความแจ้งเตือนภาษาไทย
            'name.required' => 'กรุณากรอกชื่อ-นามสกุล',
            'email.required' => 'กรุณากรอกอีเมล',
            'email.unique' => 'อีเมลนี้ถูกใช้งานไปแล้ว',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'password.confirmed' => 'รหัสผ่านยืนยันไม่ตรงกัน',
        ]);

        // 2. สร้าง User ใหม่ลงฐานข้อมูล
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // เข้ารหัส Password เสมอ
            // ถ้ามี avatar เริ่มต้น ใส่ตรงนี้ได้ครับ เช่น 'avatar' => 'default.png'
        ]);

        // 3. สมัครเสร็จแล้ว ให้ Login เข้าระบบเลยทันที (Auto Login)
        Auth::login($user);

        // 4. ส่งไปหน้า Dashboard
        return redirect('/dashboard');
    }
}