<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CpptApiController extends Controller
{
    // =======================
    // 🔥 CURL HELPER
    // =======================
    private function curlPost($url, $data = [])
    {
        $ch = curl_init($url);

        $payload = json_encode($data);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type:application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);

            return [
                'status' => false,
                'message' => $error
            ];
        }

        curl_close($ch);

        return [
            'status' => true,
            'data' => json_decode($result, true)
        ];
    }


    // =======================
    // 🚀 CPPT CONTROLLER
    // =======================

    // ✅ GET DETAIL
    public function get_cppt_detail(Request $request)
    {
        $url = 'http://196.169.66.35/api/cppt/get/get_detail';

        $res = $this->curlPost($url, [
            'Encounter_ID' => $request->Encounter_ID
        ]);

        return response()->json([
            "metadata" => [
                "code" => $res['status'] ? 200 : 500,
                "message" => $res['status'] ? "Berhasil" : $res['message']
            ],
            "response" => [
                "data" => $res['data'] ?? null
            ]
        ]);
    }


    // ✅ GET HISTORY
    public function get_cppt_history(Request $request)
    {
        $url = 'http://196.169.66.35/api/cppt/get/history';

        $res = $this->curlPost($url, [
            'cppt_d_id' => $request->cppt_d_id
        ]);

        return response()->json([
            "metadata" => [
                "code" => $res['status'] ? 200 : 500,
                "message" => $res['status'] ? "Berhasil" : $res['message']
            ],
            "response" => [
                "data" => $res['data'] ?? null
            ]
        ]);
    }


    // ✅ STORE (ADD / EDIT)
    public function store_cppt(Request $request, $mode)
    {
        $url = "http://196.169.66.35/api/cppt/store/$mode";

        $res = $this->curlPost($url, $request->all());
        // return response()->json([$url,$request->all()]);
        return response()->json([
            "metadata" => [
                "code" => $res['status'] ? 200 : 500,
                "message" => $res['status'] ? "Berhasil simpan" : $res['message']
            ],
            "response" => [
                "data" => $res['data'] ?? null
            ]
        ]);
    }


    // ✅ DELETE
    public function delete_cppt(Request $request)
    {
        $url = 'http://196.169.66.35/api/cppt/delete';

        $res = $this->curlPost($url, [
            'cppt_d_id' => $request->cppt_d_id,
            'ppa' => $request->ppa
        ]);

        return response()->json([
            "metadata" => [
                "code" => $res['status'] ? 200 : 500,
                "message" => $res['status'] ? "Berhasil hapus" : $res['message']
            ],
            "response" => [
                "data" => $res['data'] ?? null
            ]
        ]);
    }


    // ✅ APPROVE (verifikasi / antar_shift)
    public function approve_cppt(Request $request, $action)
    {
        $url = "http://196.169.66.35/api/cppt/approve/$action";

        $res = $this->curlPost($url, [
            'cppt_d_id' => $request->cppt_d_id
        ]);

        return response()->json([
            "metadata" => [
                "code" => $res['status'] ? 200 : 500,
                "message" => $res['status'] ? "Berhasil approve" : $res['message']
            ],
            "response" => [
                "data" => $res['data'] ?? null
            ]
        ]);
    }


    // ✅ CEK MAP
    public function cek_map(Request $request)
    {
        $url = 'http://196.169.66.35/api/master-t/cek_validation';

        $res = $this->curlPost($url, [
            'remark' => $request->remark,
            'name' => $request->name,
            'type' => $request->type,
            'type_a' => $request->type_a
        ]);

        return response()->json([
            "metadata" => [
                "code" => $res['status'] ? 200 : 500,
                "message" => $res['status'] ? "Berhasil hit MAP" : $res['message']
            ],
            "response" => [
                "data" => $res['data'] ?? null
            ]
        ]);
    }
}
