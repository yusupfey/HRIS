<?php

namespace App\Http\Controllers;

use App\Models\MPeriod;
use App\Models\Payroll;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
   
    public function data(){
            // $data = MPeriod::orderBy('start_date', 'desc')
            $data = MPeriod::get();

        return response()->json([
            'code' => 200,
            'message' => 'Success',
            'data' => $data
        ], 200);
    }
    public function show($id)
    {
        $period = MPeriod::where('id',$id)->first();

        if (!$period) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'code' => 200,
            'message' => 'Success',
            'id' => $id,
            'data' => $period
        ], 200);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'message' => $validator->errors()->first(),
            ], 400);
        }

        // 🔥 Cegah overlap period
        $overlap = MPeriod::where(function ($q) use ($request) {
            $q->whereBetween('start_date', [$request->start_date, $request->end_date])
            ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
        })->exists();

        if ($overlap) {
            return response()->json([
                'code' => 400,
                'message' => 'Periode overlap dengan yang sudah ada',
            ], 400);
        }

        $period = MPeriod::create([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
            'status' => 'open'
        ]);

        return response()->json([
            'code' => 200,
            'message' => 'Periode berhasil dibuat',
            'data' => $period
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $period = MPeriod::find($id);

        if (!$period) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'message' => $validator->errors()->first(),
            ], 400);
        }

        // 🔥 Cegah overlap (exclude dirinya sendiri)
        $overlap = MPeriod::where('id', '!=', $id)
            ->where(function ($q) use ($request) {
                $q->whereBetween('start_date', [$request->start_date, $request->end_date])
                ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
            })->exists();

        if ($overlap) {
            return response()->json([
                'code' => 400,
                'message' => 'Periode overlap dengan yang sudah ada',
            ], 400);
        }

        $period->update([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
        ]);

        return response()->json([
            'code' => 200,
            'message' => 'Periode berhasil diupdate',
        ], 200);
    }
    public function updateStatus($id)
    {
        $period = MPeriod::find($id);

        if (!$period) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $newStatus = $period->status === 'open' ? 'closed' : 'open';

        $period->update([
            'status' => $newStatus
        ]);

        return response()->json([
            'code' => 200,
            'message' => 'Status berhasil diubah ke ' . $newStatus,
        ], 200);
    }

    public function destroy($id)
    {
        $period = MPeriod::find($id);

        if (!$period) {
            return response()->json([
                'code' => 404,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        // 🔥 Cegah delete kalau sudah dipakai payroll
        $used = Payroll::where('period_id', $id)->exists();

        if ($used) {
            return response()->json([
                'code' => 400,
                'message' => 'Periode sudah digunakan di payroll',
            ], 400);
        }

        $period->delete();

        return response()->json([
            'code' => 200,
            'message' => 'Periode berhasil dihapus',
        ], 200);
    }
}
