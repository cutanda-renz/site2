<?php

namespace App\Http\Controllers;

use App\Models\UserJob;
use App\Traits\ApiResponder;
use Illuminate\Http\Request;

class UserJobController extends Controller
{
    use ApiResponder;

    public function index()
    {
        $usersjob = UserJob::all();
        return $this->successResponse($usersjob);
    }

    public function show($id)
    {
        $userjob = UserJob::findOrFail($id);
        return $this->successResponse($userjob);
    }
}