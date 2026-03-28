<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserJob;
use App\Traits\ApiResponder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    use ApiResponder;

    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Get all users
     */
    public function index()
    {
        $users = User::all();
        return $this->successResponse($users);
    }

    /**
     * Add a new user
     */
    public function add(Request $request)
    {
        $rules = [
            'username' => 'required|max:20',
            'password' => 'required|max:20',
            'gender' => 'required|in:Male,Female',
            'jobid' => 'required|numeric|min:1'
        ];

        $this->validate($request, $rules);
        
        // Validate if jobid exists
        $userjob = UserJob::findOrFail($request->jobid);
        
        $user = User::create($request->all());
        return $this->successResponse($user, Response::HTTP_CREATED);
    }

    /**
     * Get specific user
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return $this->successResponse($user);
    }

    /**
     * Update user
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'username' => 'max:20',
            'password' => 'max:20',
            'gender' => 'in:Male,Female',
            'jobid' => 'numeric|min:1'
        ];

        $this->validate($request, $rules);

        // Validate if jobid exists if provided
        if ($request->has('jobid')) {
            $userjob = UserJob::findOrFail($request->jobid);
        }

        $user = User::findOrFail($id);
        $user->fill($request->all());

        if ($user->isClean()) {
            return $this->errorResponse('At least one value must change', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user->save();
        return $this->successResponse($user);
    }

    /**
     * Delete user
     */
    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return $this->successResponse($user);
    }
}