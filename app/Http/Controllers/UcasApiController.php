<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UcasApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        try {
            $response = Http::post('https://quiztoxml.ucas.edu.ps/api/login', [
                'username' => $request->username,
                'password' => $request->password,
            ]);

            $data = $response->json();

            if (!$data) {
                return response()->json([
                    'message' => 'لم يتم استلام response صحيح من API'
                ], 500);
            }

            if (
                (isset($data['message']) && $data['message'] === 'كلمة المرور او اسم المستخدم خطا') ||
                (isset($data['msg']) && $data['msg'] === 'كلمة المرور او اسم المستخدم خطا')
            ) {
                return response()->json([
                    'message' => 'كلمة المرور او اسم المستخدم خطا'
                ], 401);
            }

            $studentNumber = $data['data']['user_id'] ?? null;

            $studentName = $data['data']['user_en_name']
                ?? $data['data']['user_ar_name']
                ?? null;

            $token = $data['Token'] ?? null;

            if (!$studentNumber || !$studentName || !$token) {
                return response()->json([
                    'message' => 'لم يتم التعرف على بيانات الطالب من response'
                ], 500);
            }

            $student = Student::updateOrCreate(
                ['student_number' => $studentNumber],
                [
                    'student_name' => $studentName,
                    'token' => $token,
                ]
            );

            return response()->json([
                'message' => 'تم تسجيل الدخول وتخزين بيانات الطالب بنجاح',
                'student' => $student,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء الاتصال بـ API تسجيل الدخول',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getTable(Request $request)
    {
        $request->validate([
            'student_number' => 'required',
        ]);

        try {
            $student = Student::where('student_number', $request->student_number)->first();

            if (!$student) {
                return response()->json([
                    'message' => 'الطالب غير موجود'
                ], 404);
            }

            $response = Http::post('https://quiztoxml.ucas.edu.ps/api/get-table', [
                'user_id' => $student->student_number,
                'token' => $student->token,
            ]);

            $data = $response->json();

            if (!$data) {
                return response()->json([
                    'message' => 'لم يتم استلام response صحيح من API الجدول'
                ], 500);
            }

            if (
                (isset($data['message']) && $data['message'] === 'كلمة المرور او اسم المستخدم خطا') ||
                (isset($data['msg']) && $data['msg'] === 'كلمة المرور او اسم المستخدم خطا')
            ) {
                return response()->json([
                    'message' => 'كلمة المرور او اسم المستخدم خطا'
                ], 401);
            }

            $tableRows = $data['data']
                ?? $data['table']
                ?? $data['schedule']
                ?? [];

            if (!is_array($tableRows)) {
                return response()->json([
                    'message' => 'بيانات الجدول ليست بصيغة صحيحة'
                ], 500);
            }

            Schedule::where('student_id', $student->id)->delete();

            foreach ($tableRows as $row) {
                Schedule::create([
                    'student_id'   => $student->id,
                    'course_name'  => $row['course_name'] ?? $row['subject_name'] ?? $row['name'] ?? null,
                    'course_code'  => $row['course_code'] ?? $row['subject_code'] ?? $row['code'] ?? null,
                    'section'      => $row['section'] ?? null,
                    'day'          => $row['day'] ?? null,
                    'time'         => $row['time'] ?? null,
                    'room'         => $row['room'] ?? null,
                    'teacher_name' => $row['teacher_name'] ?? $row['teacher'] ?? $row['doctor_name'] ?? null,
                    'semester'     => 'الفصل الأول 2025/2026',
                ]);
            }

            return response()->json([
                'message' => 'تم جلب الجدول وتخزينه بنجاح',
                'student' => $student,
                'rows_count' => count($tableRows),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء الاتصال بـ API الجدول',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function showStudentTable($studentNumber)
    {
        $student = Student::where('student_number', $studentNumber)->with('schedules')->first();

        if (!$student) {
            return response()->json([
                'message' => 'الطالب غير موجود'
            ], 404);
        }

        return response()->json([
            'student' => $student,
            'schedules' => $student->schedules
        ]);
    }
}