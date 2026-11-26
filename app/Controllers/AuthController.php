<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Models\PelangganModel;
use App\Services\AuthService;

final class AuthController
{
    private AuthService $authService;
    private PelangganModel $pelangganModel;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->pelangganModel = new PelangganModel();
    }

    public function showUserLogin(Request $request): void
    {
        if (Auth::check(Auth::ROLE_PELANGGAN)) {
            Response::redirect(url('/'));
        }

        Response::html(View::render('auth/login_user', [
            'title' => 'Sign In',
            'error' => Session::flash('error'),
            'success' => Session::flash('success'),
        ], 'layouts/auth_user'));
    }

    public function showUserRegister(Request $request): void
    {
        if (Auth::check(Auth::ROLE_PELANGGAN)) {
            Response::redirect(url('/'));
        }

        Response::html(View::render('auth/register_user', [
            'title' => 'Sign Up',
            'error' => Session::flash('error'),
            'success' => Session::flash('success'),
        ], 'layouts/auth_user'));
    }

    public function userLogin(Request $request): void
    {
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        $user = $this->authService->attempt(Auth::ROLE_PELANGGAN, $username, $password);
        if ($user === null) {
            Session::flash('error', 'Username/ID Pelanggan atau Password salah.');
            Response::redirect(url('/auth/user'));
        }

        Session::remove('guest');
        Auth::login(Auth::ROLE_PELANGGAN, (string) $user->id_pelanggan, (string) $user->nama);
        Response::redirect(url('/'));
    }

    public function registerPelanggan(Request $request): void
    {
        $idPelanggan = trim((string) $request->input('id_pelanggan', ''));
        $nama = trim((string) $request->input('nama', ''));
        $alamat = trim((string) $request->input('alamat', ''));
        $noHp = trim((string) $request->input('no_hp', ''));
        $password = (string) $request->input('password', '');
        $confirm = (string) $request->input('password_confirmation', '');

        if ($idPelanggan === '' || $nama === '' || $alamat === '' || $noHp === '' || $password === '') {
            Session::flash('error', 'Semua field pendaftaran wajib diisi.');
            Response::redirect(url('/auth/register'));
        }

        if ($confirm !== '' && $password !== $confirm) {
            Session::flash('error', 'Konfirmasi password tidak cocok.');
            Response::redirect(url('/auth/register'));
        }

        if ($this->pelangganModel->find($idPelanggan) !== null) {
            Session::flash('error', 'Username atau ID Pelanggan sudah terdaftar. Gunakan ID lain.');
            Response::redirect(url('/auth/register'));
        }

        $this->pelangganModel->create(
            $idPelanggan,
            $nama,
            $alamat,
            $noHp,
            AuthService::hashPassword($password)
        );

        Session::flash('success', 'Pendaftaran berhasil! Silakan login dengan akun baru Anda.');
        Response::redirect(url('/auth/user'));
    }

    public function showStaffLogin(Request $request): void
    {
        if (Auth::check(Auth::ROLE_ADMIN)) {
            Response::redirect(url('/admin'));
        }
        if (Auth::check(Auth::ROLE_STAFF)) {
            Response::redirect(url('/transaksi'));
        }

        Response::html(View::render('auth/login_staff', [
            'title' => 'Login Admin / Staff',
            'error' => Session::flash('error'),
        ], 'layouts/auth'));
    }

    public function staffLogin(Request $request): void
    {
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        if ($username === '' || $password === '') {
            Session::flash('error', 'Username dan Password wajib diisi.');
            Response::redirect(url('/auth/staff'));
        }

        $portalAuth = $this->authService->attemptPortal($username, $password);
        if ($portalAuth === null) {
            Session::flash('error', 'Username atau Password salah.');
            Response::redirect(url('/auth/staff'));
        }

        $role = $portalAuth['role'];
        $user = $portalAuth['user'];
        Auth::login($role, (int) $user->id, (string) $user->nama);

        Response::redirect(url($role === Auth::ROLE_ADMIN ? '/admin' : '/transaksi'));
    }

    public function logout(Request $request): void
    {
        $role = (string) $request->input('role', '');
        if ($role === Auth::ROLE_ADMIN) {
            Auth::logout(Auth::ROLE_ADMIN);
            Response::redirect(url('/auth/staff'));
        }
        if ($role === Auth::ROLE_STAFF) {
            Auth::logout(Auth::ROLE_STAFF);
            Response::redirect(url('/auth/staff'));
        }

        Auth::logout(Auth::ROLE_PELANGGAN);
        Session::remove('guest');
        Response::redirect(url('/auth/user'));
    }
}
