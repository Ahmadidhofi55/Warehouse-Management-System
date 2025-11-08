<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UsersController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = User::select(['id', 'name', 'email', 'role', 'created_at']);

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($user) {
                    return $user->created_at->format('d M Y H:i');
                })
                ->addColumn('role_badge', function ($user) {
                    $badgeClass = '';
                    switch ($user->role) {
                        case 'administrator':
                            $badgeClass = 'danger';
                            break;
                        case 'manager':
                            $badgeClass = 'warning';
                            break;
                        case 'staff':
                            $badgeClass = 'info';
                            break;
                        default:
                            $badgeClass = 'secondary';
                            break;
                    }
                    return '<span class="badge badge-' . $badgeClass . '">' . ucfirst($user->role) . '</span>';
                })
                ->addColumn('action', function (User $user) {
                    $btn = '<a href="' . route('admin.Users.show', $user->id) . '" class="btn btn-info btn-sm mx-1" title="View"><i class="fas fa-eye"></i></a>';
                    $btn .= '<a href="' . route('admin.Users.edit', $user->id) . '" class="btn btn-warning btn-sm mx-1" title="Edit"><i class="fas fa-edit"></i></a>';
                  $btn .= '<button type="button" class="btn btn-danger btn-sm mx-1 delete-user-btn" ' .
                            'data-toggle="modal" data-target="#deleteConfirmationModal" title="Delete">' .
                            '<i class="fas fa-trash"></i>' .
                            '</button>';
                    return $btn;
                })
                ->rawColumns(['role_badge', 'action'])
                ->make(true);
        }
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', Rule::in(['administrator', 'manager', 'staff'])],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Users: ' . $user->name,
        ]);
        return redirect()->route('admin.Users.index')->with('success', 'User created successfully.');
    }

public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

  public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
            'role'      => ['required', Rule::in(['administrator', 'manager', 'staff'])],
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->role  = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated User: ' . $user->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return redirect()->route('admin.Users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Users: ' . $user->name,
        ]);
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
