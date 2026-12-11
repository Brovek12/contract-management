<?php

namespace App\Http\Controllers;

use App\Models\Kelurahan;
use App\Models\User;
use App\Models\HRD\Contract;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    protected $manajemenUser;

    public function __construct(User $manajemenUser)
    {
        $this->manajemenUser = $manajemenUser;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasPermissionTo('read-users')) {
            abort(403);
        }

        $roleId = $request->query('role');

        $usersQuery = User::query();

        if ($roleId) {
            $usersQuery = $usersQuery->whereHas('roles', function ($query) use ($roleId) {
                $query->where('roles.id', $roleId);
            });
        }

        $db = $usersQuery->latest()->get();

        $view = [
            'data' => $db,
            'role' => Role::all(),
        ];

        return view('admin.users.index', $view);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $user = Auth::user();

    DB::beginTransaction();
    try {
        $request->validate([
            'username'        => 'required|string',
            'email'           => 'required|string|email',
            'phone'           => 'required|string',
            'employee_number' => 'required|string|unique:users,employee_number',
            'name'            => 'required|string',
            'no_ktp'          => 'required|digits:16|unique:users,no_ktp',
            'tanggal_lahir'   => 'required|date|before:today',
            'password'        => 'required|string|min:6',
            'role'            => 'required|string',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $usernameTersedia = $this->manajemenUser->where('username', $request->username)->first();
        if ($usernameTersedia !== null) {
            throw new Exception('Username Telah Dipakai!');
        }

        $emailTersedia = $this->manajemenUser->where('email', $request->email)->first();
        if ($emailTersedia !== null) {
            throw new Exception('Email Telah Dipakai!');
        }

        $data = [
            'username'        => $request->username,
            'name'            => $request->name,
            'email'           => $request->email,
            'phone'           => $request->phone,
            'employee_number' => $request->employee_number,
            'no_ktp'          => $request->no_ktp,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'password'        => bcrypt($request->password),
        ];

        if ($request->hasFile('foto')) {
            $image = $request->file('foto');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('photos'), $imageName);
            $data['foto'] = 'photos/' . $imageName;
        }

        $user = $this->manajemenUser->create($data);
        $user->syncRoles([$request->role]);

        DB::commit();

        session()->flash('OK', 'Data berhasil ditambahkan!');
        return redirect()->route('user.index');
    } catch (Exception $e) {
        DB::rollBack();

        session()->flash('ERR', 'Data gagal ditambahkan: ' . $e->getMessage());
        return redirect()->back()->withInput();
    }
}

    /**
     * Display the specified resource.
     */
   public function show(User $user)
{
  $contracts = Contract::where('user_id', $user->id)
    ->orderByDesc('start_date')
    ->get(['id', 'contract_number', 'type', 'status', 'start_date', 'end_date']);

    return view('admin.users.detail', compact('user', 'contracts'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, User $user)
{
    DB::beginTransaction();

    try {
        $request->validate([
            'username'      => 'required|string|unique:users,username,' . $user->id,
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'phone'         => 'required|string',
            'name'          => 'required|string',
            'no_ktp'        => 'required|digits:16|unique:users,no_ktp,' . $user->id,
            'tanggal_lahir' => 'required|date|before:today',
            'role'          => 'required|string',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'password'      => 'nullable|string|min:6',
        ]);

        $user->username      = $request->username;
        $user->email         = $request->email;
        $user->phone         = $request->phone;
        $user->name          = $request->name;
        $user->no_ktp        = $request->no_ktp;
        $user->tanggal_lahir = $request->tanggal_lahir;

        if ($request->hasFile('foto')) {
            if ($user->foto && file_exists(public_path($user->foto))) {
                unlink(public_path($user->foto));
            }

            $image = $request->file('foto');
            $imageName = time() . '_' . $user->id . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('photos'), $imageName);

            $user->foto = 'photos/' . $imageName;
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();
        $user->syncRoles([$request->role]);

        DB::commit();

        return redirect()->route('user.index')->with('OK', 'Data berhasil diupdate!');
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()->withInput()->with('ERR', 'Data gagal diupdate: ' . $e->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = Auth::user();

        // if (!$user->hasPermissionTo('delete-users')) {
        //     abort(403, 'Unallowed.');
        // }

        DB::beginTransaction();
        try {
            $manajemenUser = User::findOrFail($id);
            $manajemenUser->delete();

            DB::commit();

            session()->flash('OK', 'Data berhasil dihapus!');
            return redirect()->route('user.index');
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // PostgreSQL: 23503 = foreign_key_violation
            // MySQL:      23000 = integrity constraint violation
            $sqlState = $e->errorInfo[0] ?? $e->getCode();

            if ($sqlState === '23503' || $sqlState === '23000') {
                $message = 'User terkait data lain dan tidak bisa dihapus!';
            } else {
                $message = 'Terjadi kesalahan: ' . $e->getMessage();
            }

            session()->flash('ERR', $message);
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('ERR', 'Data gagal dihapus: ' . $e->getMessage());
        }

        return redirect()->back()->withInput();
    }

    public function getUserContracts($id)
{
    $contracts = Contract::with('project')
        ->where('user_id', $id)
        ->orderBy('start_date', 'desc')
        ->get();

    return response()->json($contracts);
}
public function getUserContractsProfile($id)
{
    abort_unless(auth()->user()->can('read-contracts'), 403);

    $contracts = Contract::where('user_id', $id)
        ->orderBy('start_date', 'desc')
        ->get(['id', 'contract_number', 'start_date', 'end_date'])
        ->map(fn ($c) => [
            'contract_number' => $c->contract_number,
            'year'            => $c->start_date?->format('Y'),
            'start_date'      => $c->start_date?->translatedFormat('d M Y'),
            'end_date'        => $c->end_date?->translatedFormat('d M Y'),
            'is_active'       => $c->end_date ? $c->end_date->gte(today()) : false,
        ]);

    return response()->json($contracts);
}
}