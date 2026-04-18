<?php

namespace App\Http\Controllers;

use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AuthController extends Controller
{
    // ==========================================
    // SHOW LOGIN PAGE
    // ==========================================
    public function showLogin()
    {
        return view('auth.login');
    }

    // ==========================================
    // PROSES LOGIN
    // ==========================================
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email wajib diisi!',
            'email.email'       => 'Format email tidak valid!',
            'password.required' => 'Password wajib diisi!',
            'password.min'      => 'Password minimal 6 karakter!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar!'])->withInput();
        }

        if (!$user->is_verified) {
            session(['pending_verification_email' => $user->email]);
            $this->sendOtp($user->email, 'registration');
            return redirect()->route('otp.verify')
                ->with('warning', 'Akun belum diverifikasi. Kode OTP telah dikirim ke email Anda!');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah!'])->withInput();
        }

        Auth::login($user, $request->has('remember'));

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang kembali, ' . $user->name . '! 👋');
        }

        return redirect()->route('user.dashboard')
            ->with('success', 'Selamat datang kembali, ' . $user->name . '! 👋');
    }

    // ==========================================
    // SHOW REGISTER PAGE
    // ==========================================
    public function showRegister()
    {
        return view('auth.register');
    }

    // ==========================================
    // PROSES REGISTER
    // ==========================================
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                  => 'required|string|min:3|max:100',
            'email'                 => 'required|email|unique:users,email',
            'phone'                 => 'required|string|min:10|max:15',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'name.required'      => 'Nama wajib diisi!',
            'name.min'           => 'Nama minimal 3 karakter!',
            'email.required'     => 'Email wajib diisi!',
            'email.email'        => 'Format email tidak valid!',
            'email.unique'       => 'Email sudah terdaftar!',
            'phone.required'     => 'Nomor HP wajib diisi!',
            'phone.min'          => 'Nomor HP minimal 10 digit!',
            'password.required'  => 'Password wajib diisi!',
            'password.min'       => 'Password minimal 8 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Buat user baru (belum verified)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => 'user',
            'is_verified' => false,
        ]);

        // Kirim OTP ke email
        $this->sendOtp($user->email, 'registration');

        // Simpan email di session untuk verifikasi
        session(['pending_verification_email' => $user->email]);

        return redirect()->route('otp.verify')
            ->with('success', 'Registrasi berhasil! Kode OTP telah dikirim ke ' . $user->email);
    }

    // ==========================================
    // SHOW VERIFY OTP PAGE
    // ==========================================
    public function showVerifyOtp()
    {
        if (!session('pending_verification_email')) {
            return redirect()->route('register')
                ->with('error', 'Sesi habis. Silakan daftar kembali!');
        }

        return view('auth.verify-otp', [
            'email' => session('pending_verification_email')
        ]);
    }

    // ==========================================
    // PROSES VERIFY OTP
    // ==========================================
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi!',
            'otp.size'     => 'Kode OTP harus 6 digit!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $email = session('pending_verification_email');

        if (!$email) {
            return redirect()->route('register')
                ->with('error', 'Sesi habis. Silakan daftar kembali!');
        }

        $otp = Otp::where('email', $email)
            ->where('otp', $request->otp)
            ->where('type', 'registration')
            ->where('is_used', false)
            ->first();

        if (!$otp) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid!']);
        }

        if ($otp->isExpired()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa! Silakan minta OTP baru.']);
        }

        // Tandai OTP sudah digunakan
        $otp->update(['is_used' => true]);

        // Verifikasi user
        $user = User::where('email', $email)->first();
        $user->update([
            'is_verified'       => true,
            'email_verified_at' => now(),
        ]);

        // Hapus session
        session()->forget('pending_verification_email');

        // Login otomatis
        Auth::login($user);

        return redirect()->route('user.dashboard')
            ->with('success', 'Akun berhasil diverifikasi! Selamat datang, ' . $user->name . '! 🎉');
    }

    // ==========================================
    // RESEND OTP
    // ==========================================
    public function resendOtp(Request $request)
    {
        $email = session('pending_verification_email');

        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi habis!'
            ], 400);
        }

        // Invalidate OTP lama
        Otp::where('email', $email)
            ->where('type', 'registration')
            ->where('is_used', false)
            ->update(['is_used' => true]);

        // Kirim OTP baru
        $this->sendOtp($email, 'registration');

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP baru telah dikirim ke ' . $email
        ]);
    }

    // ==========================================
    // SHOW FORGOT PASSWORD PAGE
    // ==========================================
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // ==========================================
    // KIRIM OTP RESET PASSWORD
    // ==========================================
    public function sendResetOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email'    => 'Format email tidak valid!',
            'email.exists'   => 'Email tidak terdaftar!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Invalidate OTP lama
        Otp::where('email', $request->email)
            ->where('type', 'reset_password')
            ->where('is_used', false)
            ->update(['is_used' => true]);

        // Kirim OTP reset password
        $this->sendOtp($request->email, 'reset_password');

        session(['reset_password_email' => $request->email]);

        return redirect()->route('password.reset.otp')
            ->with('success', 'Kode OTP telah dikirim ke ' . $request->email);
    }

    // ==========================================
    // SHOW RESET OTP PAGE
    // ==========================================
    public function showResetOtp()
    {
        if (!session('reset_password_email')) {
            return redirect()->route('password.forgot')
                ->with('error', 'Sesi habis. Silakan coba lagi!');
        }

        return view('auth.reset-otp', [
            'email' => session('reset_password_email')
        ]);
    }

    // ==========================================
    // VERIFY RESET OTP
    // ==========================================
    public function verifyResetOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi!',
            'otp.size'     => 'Kode OTP harus 6 digit!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $email = session('reset_password_email');

        if (!$email) {
            return redirect()->route('password.forgot')
                ->with('error', 'Sesi habis!');
        }

        $otp = Otp::where('email', $email)
            ->where('otp', $request->otp)
            ->where('type', 'reset_password')
            ->where('is_used', false)
            ->first();

        if (!$otp) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid!']);
        }

        if ($otp->isExpired()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa!']);
        }

        $otp->update(['is_used' => true]);

        session(['reset_password_verified' => true]);

        return redirect()->route('password.new')
            ->with('success', 'OTP terverifikasi! Silakan buat password baru.');
    }

    // ==========================================
    // SHOW NEW PASSWORD PAGE
    // ==========================================
    public function showNewPassword()
    {
        if (!session('reset_password_email') || !session('reset_password_verified')) {
            return redirect()->route('password.forgot')
                ->with('error', 'Sesi habis. Silakan mulai dari awal!');
        }

        return view('auth.new-password');
    }

    // ==========================================
    // PROSES RESET PASSWORD
    // ==========================================
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'password.required'  => 'Password baru wajib diisi!',
            'password.min'       => 'Password minimal 8 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $email = session('reset_password_email');

        if (!$email || !session('reset_password_verified')) {
            return redirect()->route('password.forgot')
                ->with('error', 'Sesi habis!');
        }

        $user = User::where('email', $email)->first();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus semua session reset
        session()->forget(['reset_password_email', 'reset_password_verified']);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru. 🎉');
    }

    // ==========================================
    // LOGOUT
    // ==========================================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar. Sampai jumpa! 👋');
    }

    // ==========================================
    // HELPER: SEND OTP EMAIL
    // ==========================================
    private function sendOtp(string $email, string $type): void
    {
        // Generate 6 digit OTP
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Simpan ke database
        Otp::create([
            'email'      => $email,
            'otp'        => $otpCode,
            'type'       => $type,
            'is_used'    => false,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        // Kirim email
        $subject = $type === 'registration'
            ? '🍽️ Kode Verifikasi Akun - Makan Yuk!'
            : '🔐 Kode Reset Password - Makan Yuk!';

        $user = User::where('email', $email)->first();
        $userName = $user ? $user->name : 'Pengguna';

        Mail::send([], [], function ($message) use ($email, $otpCode, $subject, $userName, $type) {
            $message->to($email)
                ->subject($subject)
                ->html($this->buildOtpEmailHtml($otpCode, $userName, $type));
        });
    }

    // ==========================================
    // HELPER: BUILD OTP EMAIL HTML
    // ==========================================
    private function buildOtpEmailHtml(string $otp, string $name, string $type): string
    {
        $title = $type === 'registration'
            ? 'Verifikasi Akun Anda'
            : 'Reset Password Anda';

        $desc = $type === 'registration'
            ? 'Terima kasih telah mendaftar di <strong>Makan Yuk! - Restoran Horas</strong>. Gunakan kode OTP berikut untuk memverifikasi akun Anda:'
            : 'Kami menerima permintaan reset password untuk akun Anda di <strong>Makan Yuk! - Restoran Horas</strong>. Gunakan kode OTP berikut:';

        return '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: Poppins, Arial, sans-serif; background: #f3f4f6; }
                .wrapper { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #1e40af, #2563eb); padding: 40px 30px; text-align: center; }
                .header h1 { color: #fff; font-size: 28px; font-weight: 800; }
                .header h1 span { color: #fbbf24; }
                .header p { color: #bfdbfe; margin-top: 6px; font-size: 14px; }
                .body { padding: 40px 30px; }
                .greeting { font-size: 18px; font-weight: 600; color: #1f2937; margin-bottom: 16px; }
                .desc { color: #6b7280; font-size: 15px; line-height: 1.7; margin-bottom: 30px; }
                .otp-box { background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 2px dashed #2563eb; border-radius: 16px; padding: 30px; text-align: center; margin: 20px 0; }
                .otp-label { font-size: 13px; color: #6b7280; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 12px; }
                .otp-code { font-size: 52px; font-weight: 800; color: #1e40af; letter-spacing: 12px; }
                .otp-expire { font-size: 13px; color: #ef4444; margin-top: 12px; font-weight: 500; }
                .warning { background: #fef9c3; border-left: 4px solid #f59e0b; padding: 16px 20px; border-radius: 8px; margin: 20px 0; }
                .warning p { color: #92400e; font-size: 13px; line-height: 1.6; }
                .footer { background: #f9fafb; padding: 24px 30px; text-align: center; border-top: 1px solid #e5e7eb; }
                .footer p { color: #9ca3af; font-size: 12px; line-height: 1.7; }
                .footer strong { color: #2563eb; }
            </style>
        </head>
        <body>
            <div class="wrapper">
                <div class="header">
                    <h1>🍽️ <span>Makan</span> Yuk!</h1>
                    <p>Restoran Horas - ' . $title . '</p>
                </div>
                <div class="body">
                    <p class="greeting">Halo, ' . $name . '! 👋</p>
                    <p class="desc">' . $desc . '</p>
                    <div class="otp-box">
                        <p class="otp-label">Kode OTP Anda</p>
                        <p class="otp-code">' . $otp . '</p>
                        <p class="otp-expire">⏱ Berlaku selama 10 menit</p>
                    </div>
                    <div class="warning">
                        <p>⚠️ <strong>Jangan bagikan kode ini kepada siapapun!</strong> Tim Makan Yuk tidak akan pernah meminta kode OTP Anda. Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.</p>
                    </div>
                </div>
                <div class="footer">
                    <p>Email ini dikirim secara otomatis oleh sistem <strong>Makan Yuk! - Restoran Horas</strong>.<br>Mohon jangan membalas email ini.</p>
                    <p style="margin-top: 8px;">© ' . date('Y') . ' Makan Yuk! - Restoran Horas. All Rights Reserved.</p>
                </div>
            </div>
        </body>
        </html>';
    }
}