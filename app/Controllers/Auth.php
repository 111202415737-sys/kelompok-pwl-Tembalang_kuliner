<?php

namespace App\Controllers;

use App\Libraries\WahaService;
use App\Models\PasswordResetModel;
use App\Models\RememberTokenModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected WahaService $waha;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->waha      = new WahaService();
    }

    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'title' => 'Login'
        ]);
    }

    public function register()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register', [
            'title' => 'Register'
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $remember = (bool) $this->request->getPost('remember');

        $user = $this->userModel->getUserByEmail($email);

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if (!$user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
        }

        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $session = session();
        $session->set([
            'user_id'      => $user['id'],
            'username'     => $user['username'],
            'email'        => $user['email'],
            'role'         => $user['role'],
            'is_logged_in' => true,
        ]);

        $redirectUrl = $user['role'] === 'admin' ? '/admin/dashboard' : '/dashboard';
        $response    = redirect()->to($redirectUrl)->with('success', 'Selamat datang, ' . $user['username'] . '!');

        if ($remember) {
            $tokenModel            = new RememberTokenModel();
            [$selector, $validator] = $tokenModel->issueToken((int) $user['id']);
            $expiry                = 30 * DAY;
            $response->setCookie('remember_selector', $selector, $expiry);
            $response->setCookie('remember_validator', $validator, $expiry);
        }

        return $response;
    }

    public function attemptRegister()
    {
        $rules = [
            'username'         => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'permit_empty|min_length[9]|max_length[20]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[contributor,pengunjung]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $verifyToken = bin2hex(random_bytes(32));

        $data = [
            'username'            => $this->request->getPost('username'),
            'email'               => $this->request->getPost('email'),
            'phone'               => $this->request->getPost('phone'),
            'password'            => $this->request->getPost('password'),
            'role'                => $this->request->getPost('role'),
            'is_active'           => true,
            'email_verify_token'  => $verifyToken,
        ];

        $userId = $this->userModel->insert($data, true);

        if (!$userId) {
            return redirect()->back()->withInput()
                ->with('errors', $this->userModel->errors() ?: ['general' => 'Gagal mendaftar, silakan coba lagi.']);
        }

        $verifyLink = base_url('verify-email/' . $verifyToken);
        log_message('info', 'Auth: verification link for {email} -> {link}', ['email' => $data['email'], 'link' => $verifyLink]);
        $this->sendMail(
            $data['email'],
            'Verifikasi Email - ' . env('app.name', 'Kuliner App'),
            "Halo {$data['username']},\n\nTerima kasih sudah mendaftar. Klik tautan berikut untuk memverifikasi email Anda:\n{$verifyLink}\n\nJika Anda tidak merasa mendaftar, abaikan email ini."
        );

        $this->waha->sendMessage(
            $data['phone'],
            "Halo {$data['username']}! 👋\nTerima kasih sudah mendaftar di " . env('app.name', 'Kuliner App') . ". Selamat menjelajahi kuliner Tembalang!"
        );

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login. Cek email Anda untuk verifikasi akun (opsional).');
    }

    public function verifyEmail(string $token)
    {
        if ($this->userModel->verifyEmailByToken($token)) {
            return redirect()->to('/login')->with('success', 'Email berhasil diverifikasi. Silakan login.');
        }

        return redirect()->to('/login')->with('error', 'Tautan verifikasi tidak valid atau sudah digunakan.');
    }

    public function forgotPassword()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/forgot_password', ['title' => 'Lupa Password']);
    }

    public function processForgotPassword()
    {
        $rules = ['email' => 'required|valid_email'];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $user  = $this->userModel->getUserByEmail($email);

        // Always show the same message, whether or not the email exists,
        // so this endpoint can't be used to enumerate registered emails.
        $genericMessage = 'Jika email terdaftar, tautan reset password telah dikirim. Silakan cek inbox Anda.';

        if ($user && $user['is_active']) {
            $resetModel = new PasswordResetModel();
            $token      = $resetModel->createTokenForUser((int) $user['id']);
            $resetLink  = base_url('reset-password/' . $token);
            log_message('info', 'Auth: password reset link for {email} -> {link}', ['email' => $user['email'], 'link' => $resetLink]);

            $this->sendMail(
                $user['email'],
                'Reset Password - ' . env('app.name', 'Kuliner App'),
                "Halo {$user['username']},\n\nKami menerima permintaan reset password untuk akun Anda. Klik tautan berikut untuk membuat password baru (berlaku 1 jam):\n{$resetLink}\n\nJika Anda tidak meminta ini, abaikan email ini."
            );

            $this->waha->sendMessage(
                $user['phone'] ?? null,
                "🔐 Reset Password\nAda permintaan reset password untuk akun {$user['username']}. Tautan (berlaku 1 jam):\n{$resetLink}\n\nAbaikan pesan ini jika bukan Anda yang meminta."
            );
        }

        return redirect()->to('/login')->with('success', $genericMessage);
    }

    public function resetPassword(string $token)
    {
        $resetModel = new PasswordResetModel();

        if (!$resetModel->findValidToken($token)) {
            return redirect()->to('/login')->with('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
        }

        return view('auth/reset_password', ['title' => 'Reset Password', 'token' => $token]);
    }

    public function processResetPassword(string $token)
    {
        $resetModel = new PasswordResetModel();
        $resetRow   = $resetModel->findValidToken($token);

        if (!$resetRow) {
            return redirect()->to('/login')->with('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
        }

        $rules = [
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->update($resetRow['user_id'], ['password' => $this->request->getPost('password')]);
        $resetModel->markUsed($resetRow['id']);

        // Invalidate any "remember me" sessions for this user for security.
        (new RememberTokenModel())->where('user_id', $resetRow['user_id'])->delete();

        return redirect()->to('/login')->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    }

    public function logout()
    {
        $selector = $this->request->getCookie('remember_selector');
        if ($selector) {
            (new RememberTokenModel())->deleteBySelector($selector);
        }

        $response = redirect()->to('/')->with('success', 'Anda telah logout.');
        $response->deleteCookie('remember_selector');
        $response->deleteCookie('remember_validator');

        session()->destroy();

        return $response;
    }

    /**
     * Best-effort mail sender: logs the outcome instead of throwing, so the
     * request flow (registration/reset) never breaks when SMTP isn't
     * configured yet in .env (see README for production setup).
     */
    private function sendMail(string $to, string $subject, string $body): bool
    {
        try {
            $email = service('email');
            $email->setTo($to);
            $email->setFrom(env('email.fromEmail', 'no-reply@kuliner.local'), env('email.fromName', 'Kuliner App'));
            $email->setSubject($subject);
            $email->setMessage($body);

            $sent = $email->send();

            if (!$sent) {
                log_message('warning', 'Auth mail not sent to {to}: {debug}', ['to' => $to, 'debug' => $email->printDebugger(['headers'])]);
            }

            return $sent;
        } catch (\Throwable $e) {
            log_message('error', 'Auth mail failed for {to}: {msg}', ['to' => $to, 'msg' => $e->getMessage()]);

            return false;
        }
    }
}
