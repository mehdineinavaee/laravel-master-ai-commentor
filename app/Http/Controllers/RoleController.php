<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\Notification;

class RoleController extends Controller
{
    public function listRoles(Request $request)
    {
        $roles = Role::orderBy('priority', 'asc')->paginate($request->rows);

        return response()->json([
            'status' => 200,
            'roles' => $roles,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::orderBy('priority', 'asc')->get();

        return response()->json([
            'status' => 200,
            'roles' => $roles,
        ]);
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
        $role = Role::create($request->all());

        return response()->json([
            'status' => 200,
            'role' => $role,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $userId = auth('api')->id();

        $notification = Notification::where('user_id', $userId)
            ->where('type', 'role')
            ->whereJsonContains('data->role_ids', $role->id)
            ->first();

        if ($notification) {
            $notification->delete();
        }

        return response()->json([
            'status' => 200,
            'role' => $role,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $role->fill($request->only([
            'role_name',
            'role_key',
            'priority',
        ]));

        $role->save();

        return response()->json([
            'status' => 200,
            'role' => $role,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();

        return response()->json([
            'status' => 200,
            'role' => $role,
        ]);
    }
}
