<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\StoreRequest;
use App\Http\Requests\Api\User\UpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $perpage = $request->query('perpage',10);
        $users = User::query();

        if($request->filled('name'))
            $users->where('name','like','%'.trim('name').'%');

        $users = $users->paginate($perpage);

        if($users->count() === 0)
            return response()->noContent(404);

        return response()->json($users, 200);
    }

    public function show(User $user)
    {
        return response()->json($user,200);
    }

    public function store(StoreRequest $request)
    {
        $user = User::create($request->validated());

        return response()->json($user,201);
    }

    public function update(UpdateRequest $request, User $user)
    {
        $user->update($request->validated());

        return response()->json($user,200);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->noContent();
    }

    public function addFunds(User $user, Request $request)
    {
        $data = $request->validate([
            'funds' => ['required', 'numeric', 'min:0.01']
        ]);

        $user->increment('balance', $data['funds']);

        return response()->json([
            'data' => $user,
            'message' => 'New balance is ' . $user->balance
        ], 200);
    }

    public function removeFunds(User $user, Request $request)
    {
        $data = $request->validate([
            'funds' => ['required', 'numeric', 'min:0.01']
        ]);

        if($user->balance < $data['funds'])
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance. Current balance: ' . $user->balance
            ], 400);

        $user->decrement('balance', $data['funds']);

        return response()->json([
            'data' => $user,
            'message' => 'New balance is ' . $user->balance
        ], 200);
    }
}
