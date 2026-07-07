<?php

namespace App\Controllers\Api;

use App\Models\UserModel;

/**
 * User data is more sensitive than the public catalog, so every endpoint
 * here (including GET) is guarded by the X-API-KEY filter at the route
 * level - see app/Config/Routes.php.
 */
class UserController extends BaseApiController
{
    protected UserModel $userModel;

    private const SAFE_FIELDS = 'id, username, email, role, is_active, email_verified_at, created_at, updated_at';

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $users = $this->userModel->select(self::SAFE_FIELDS)->orderBy('id', 'ASC')->paginate(20);

        return $this->ok($users, 'Daftar user berhasil diambil');
    }

    public function show($id = null)
    {
        $user = $this->userModel->select(self::SAFE_FIELDS)->find($id);

        if (!$user) {
            return $this->failJson('User tidak ditemukan', 404);
        }

        return $this->ok($user, 'Detail user berhasil diambil');
    }

    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'permit_empty|in_list[admin,contributor,pengunjung]',
        ];

        if (!$this->validateData($input, $rules)) {
            return $this->failJson('Validasi gagal', 422, $this->validator->getErrors());
        }

        $input['role']      = $input['role'] ?? 'pengunjung';
        $input['is_active'] = $input['is_active'] ?? true;

        $id = $this->userModel->insert($input, true);

        if (!$id) {
            return $this->failJson('Gagal membuat user', 400, $this->userModel->errors());
        }

        return $this->ok($this->userModel->select(self::SAFE_FIELDS)->find($id), 'User berhasil dibuat', 201);
    }

    public function update($id = null)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->failJson('User tidak ditemukan', 404);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        unset($input['id']);

        if (!$this->userModel->update($id, $input)) {
            return $this->failJson('Gagal memperbarui user', 400, $this->userModel->errors());
        }

        return $this->ok($this->userModel->select(self::SAFE_FIELDS)->find($id), 'User berhasil diperbarui');
    }

    public function delete($id = null)
    {
        if (!$this->userModel->find($id)) {
            return $this->failJson('User tidak ditemukan', 404);
        }

        $this->userModel->delete($id);

        return $this->ok(null, 'User berhasil dihapus');
    }
}
