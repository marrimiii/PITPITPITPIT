<?php
// FILE: app/Http/Controllers/BranchController.php

namespace App\Http\Controllers;

use App\Models\BranchOffice;
use Illuminate\Http\JsonResponse;

class BranchController extends Controller
{
    public function index(): JsonResponse
    {
        $branches = BranchOffice::orderBy('branch_no')->get([
            'branch_no', 'street', 'area', 'city', 'postcode', 'telephone_no'
        ]);

        return response()->json(['data' => $branches], 200, [
            'Access-Control-Allow-Origin' => '*'
        ]);
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// FILE: app/Http/Controllers/StaffController.php
// Create this as a separate file — shown here for convenience
// ─────────────────────────────────────────────────────────────────────────────
//
// namespace App\Http\Controllers;
//
// use App\Models\Staff;
// use Illuminate\Http\Request;
// use Illuminate\Http\JsonResponse;
//
// class StaffController extends Controller
// {
//     public function index(Request $request): JsonResponse
//     {
//         $query = Staff::with('branch');
//
//         // Optional filter by branch_no (used when client selects a branch)
//         if ($request->has('branch_no')) {
//             $query->where('branch_no', $request->branch_no);
//         }
//
//         $staff = $query->orderBy('first_name')->get()->map(function ($s) {
//             return [
//                 'staff_no'   => $s->staff_no,
//                 'full_name'  => $s->first_name . ' ' . $s->last_name,
//                 'position'   => $s->position,
//                 'branch_no'  => $s->branch_no,
//                 'branch_city'=> $s->branch?->city,
//             ];
//         });
//
//         return response()->json(['data' => $staff], 200, [
//             'Access-Control-Allow-Origin' => '*'
//         ]);
//     }
// }
