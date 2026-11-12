<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RegisterRequest;
use App\Models\Admin\AdminModel;
use App\Repositories\Admin\AdminRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    protected $adminRepo;

    /**
     * RegisterController constructor.
     * @param AdminRepository $adminRepo
     */
    public function __construct(AdminRepository $adminRepo)
    {
        // Đóng đăng ký công khai: bắt buộc xác thực guard admin cho toàn bộ phương thức
        $this->middleware('auth:admin');
        $this->adminRepo = $adminRepo;
    }

    /**
     * Chỉ cho phép Super Admin tạo tài khoản nhân sự quản trị.
     */
    protected function ensureSuperAdmin()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            abort(403, 'Chỉ Super Admin mới có quyền tạo mới tài khoản nhân sự quản trị.');
        }
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        return view('admin.dashboard');
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $this->ensureSuperAdmin();
        return view('admin.auth.register');
    }

    /**
     * @param RegisterRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(RegisterRequest $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->all();
        $dataInsert = Arr::only($data, [
            'user_name',
            'email',
        ]);
        $allowedRoles = array_keys(AdminModel::ROLES);
        $requestedRole = $data['role'] ?? 'staff';
        $dataInsert['role'] = in_array($requestedRole, $allowedRoles, true) ? $requestedRole : 'staff';
        $dataInsert['is_active'] = 1;
        $dataInsert['password'] = Hash::make($data['password']);
        $this->adminRepo->create($dataInsert);

        return redirect()->route('admin.staff')->with('success', 'Đã tạo tài khoản nhân sự thành công!');
    }
}
