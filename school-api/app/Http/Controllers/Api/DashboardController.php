<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Grade;
use App\Models\LibraryBook;
use App\Models\Parent_;
use App\Models\Payment;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $user->role;

        $data = match ($role) {
            'super_admin' => $this->superAdminStats(),
            'school_admin' => $this->schoolAdminStats($user->school_id),
            'teacher' => $this->teacherStats($user),
            'student' => $this->studentStats($user),
            'parent' => $this->parentStats($user),
            'accountant' => $this->accountantStats($user->school_id),
            'librarian' => $this->librarianStats(),
            default => $this->schoolAdminStats($user->school_id),
        };

        return response()->json(['data' => $data, 'status' => 200]);
    }

    private function superAdminStats(): array
    {
        $totalSchools = School::count();
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalRevenue = Payment::where('status', 'paid')->sum('paid_amount');

        return [
            'totalSchools' => $totalSchools,
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
            'totalRevenue' => (float) $totalRevenue,
            'activeStudents' => Student::where('status', 'active')->count(),
            'newEnrollmentsThisMonth' => Student::whereMonth('created_at', now()->month)->count(),
            'pendingApprovals' => User::where('status', 'pending')->count(),
            'recentActivities' => [],
        ];
    }

    private function schoolAdminStats(?int $schoolId): array
    {
        $query = fn($q) => $schoolId ? $q->where('school_id', $schoolId) : $q;

        $totalStudents = $query(Student::query())->count();
        $totalTeachers = $query(Teacher::query())->count();
        $totalClasses = $query(ClassModel::query())->count();
        $totalRevenue = Payment::whereIn('student_id', function ($q) use ($schoolId) {
            $q->select('id')->from('students')->when($schoolId, fn($w) => $w->where('school_id', $schoolId));
        })->where('status', 'paid')->sum('paid_amount');

        $attendanceRate = Attendance::whereIn('class_id', function ($q) use ($schoolId) {
            $q->select('id')->from('classes')->when($schoolId, fn($w) => $w->where('school_id', $schoolId));
        })->where('status', 'present')->count();

        $totalAttendance = Attendance::whereIn('class_id', function ($q) use ($schoolId) {
            $q->select('id')->from('classes')->when($schoolId, fn($w) => $w->where('school_id', $schoolId));
        })->count();

        $avgGrade = Grade::whereIn('class_id', function ($q) use ($schoolId) {
            $q->select('id')->from('classes')->when($schoolId, fn($w) => $w->where('school_id', $schoolId));
        })->avg(fn($g) => ($g->score / $g->total_marks) * 100);

        return [
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
            'totalClasses' => $totalClasses,
            'totalRevenue' => (float) $totalRevenue,
            'attendanceRate' => $totalAttendance > 0 ? round(($attendanceRate / $totalAttendance) * 100) : 0,
            'averageGrade' => round($avgGrade ?? 0),
            'pendingFees' => (float) Fee::where('status', 'active')->sum('amount'),
            'upcomingExams' => Exam::where('status', 'upcoming')->count(),
            'newStudentsThisMonth' => $query(Student::query())->whereMonth('created_at', now()->month)->count(),
            'recentActivities' => [],
        ];
    }

    private function teacherStats(User $user): array
    {
        $teacher = Teacher::where('email', $user->email)->first();
        $teacherId = $teacher?->id ?? 0;

        $classIds = ClassModel::where('teacher_id', $user->id)->pluck('id');
        $totalStudents = Student::whereIn('class_id', $classIds)->count();

        $attendanceRate = Attendance::whereIn('class_id', $classIds)->where('status', 'present')->count();
        $totalAttendance = Attendance::whereIn('class_id', $classIds)->count();

        $avgGrade = Grade::whereIn('class_id', $classIds)->avg(fn($g) => ($g->score / $g->total_marks) * 100);

        return [
            'totalStudents' => $totalStudents,
            'totalClasses' => $classIds->count(),
            'totalSubjects' => $teacher ? $teacher->subjects()->count() : 0,
            'attendanceRate' => $totalAttendance > 0 ? round(($attendanceRate / $totalAttendance) * 100) : 0,
            'averageGrade' => round($avgGrade ?? 0),
            'pendingAssignments' => 0,
            'upcomingExams' => Exam::whereIn('class_id', $classIds)->where('status', 'upcoming')->count(),
            'recentActivities' => [],
        ];
    }

    private function studentStats(User $user): array
    {
        $student = Student::where('email', $user->email)->first();
        if (!$student) {
            return [
                'totalClasses' => 0, 'totalSubjects' => 0, 'attendanceRate' => 0,
                'averageGrade' => 0, 'upcomingExams' => 0, 'pendingAssignments' => 0,
                'pendingFees' => 0, 'recentActivities' => [],
            ];
        }

        $classId = $student->class_id;
        $totalSubjects = Subject::where('class_id', $classId)->count();

        $totalAttendance = Attendance::where('student_id', $student->id)->count();
        $presentAttendance = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $attendanceRate = $totalAttendance > 0 ? round(($presentAttendance / $totalAttendance) * 100) : 0;

        $avgGrade = Grade::where('student_id', $student->id)
            ->selectRaw('avg(score / total_marks * 100) as avg')
            ->value('avg');

        $upcomingExams = Exam::where('class_id', $classId)
            ->where('status', 'upcoming')
            ->count();

        $pendingAssignments = Assignment::where('class_id', $classId)
            ->where('status', 'active')
            ->where('due_date', '>=', now())
            ->count();

        $pendingFees = Fee::whereIn('id', function ($q) use ($student) {
            $q->select('fee_id')->from('payments')
                ->where('student_id', $student->id)
                ->where('status', 'pending');
        })->orWhere(function ($q) use ($classId) {
            $q->where('class_id', $classId)->where('status', 'active');
        })->sum('amount');

        return [
            'totalClasses' => $student->class_id ? 1 : 0,
            'totalSubjects' => $totalSubjects,
            'attendanceRate' => $attendanceRate,
            'averageGrade' => round($avgGrade ?? 0),
            'upcomingExams' => $upcomingExams,
            'pendingAssignments' => $pendingAssignments,
            'pendingFees' => (float) $pendingFees,
            'recentActivities' => [],
        ];
    }

    private function parentStats(User $user): array
    {
        $parent = Parent_::where('email', $user->email)->first();
        if (!$parent) {
            return [
                'totalChildren' => 0, 'totalNotifications' => 0, 'pendingFees' => 0,
                'upcomingEvents' => 0, 'recentActivities' => [],
            ];
        }

        $childrenIds = $parent->students()->pluck('students.id');
        $totalChildren = $childrenIds->count();

        $unreadNotifications = Notification::where('user_id', $user->id)
            ->where('read', false)
            ->count();

        $pendingFees = Fee::whereIn('class_id', function ($q) use ($childrenIds) {
            $q->select('class_id')->from('students')->whereIn('id', $childrenIds);
        })->where('status', 'active')->sum('amount');

        $upcomingEvents = Exam::whereIn('class_id', function ($q) use ($childrenIds) {
            $q->select('class_id')->from('students')->whereIn('id', $childrenIds);
        })->where('status', 'upcoming')->count();

        return [
            'totalChildren' => $totalChildren,
            'totalNotifications' => $unreadNotifications,
            'pendingFees' => (float) $pendingFees,
            'upcomingEvents' => $upcomingEvents,
            'recentActivities' => [],
        ];
    }

    private function accountantStats(?int $schoolId): array
    {
        $totalRevenue = Payment::where('status', 'paid')
            ->whereIn('student_id', function ($q) use ($schoolId) {
                $q->select('id')->from('students')->where('school_id', $schoolId);
            })->sum('paid_amount');

        $pendingPayments = Payment::where('status', 'pending')
            ->whereIn('student_id', function ($q) use ($schoolId) {
                $q->select('id')->from('students')->where('school_id', $schoolId);
            })->count();

        $totalFees = Fee::where('school_id', $schoolId)->where('status', 'active')->sum('amount');
        $recentTransactions = Payment::whereIn('student_id', function ($q) use ($schoolId) {
            $q->select('id')->from('students')->where('school_id', $schoolId);
        })->where('created_at', '>=', now()->subDays(30))->count();

        return [
            'totalRevenue' => (float) $totalRevenue,
            'pendingPayments' => $pendingPayments,
            'totalFees' => (float) $totalFees,
            'recentTransactions' => $recentTransactions,
            'recentActivities' => Payment::whereIn('student_id', function ($q) use ($schoolId) {
                $q->select('id')->from('students')->where('school_id', $schoolId);
            })->latest()->take(5)->get()->map(fn($p) => [
                'id' => $p->id,
                'message' => "Payment of \${$p->paid_amount} - {$p->status}",
                'timestamp' => $p->created_at,
            ])->toArray(),
        ];
    }

    private function librarianStats(): array
    {
        $totalBooks = LibraryBook::count();
        $availableCopies = LibraryBook::sum('available_copies');
        $totalCopies = LibraryBook::sum('copies');
        $borrowedBooks = $totalCopies - $availableCopies;

        return [
            'totalBooks' => $totalBooks,
            'borrowedBooks' => max(0, (int) $borrowedBooks),
            'availableBooks' => (int) $availableCopies,
            'overdueBooks' => 0,
            'recentActivities' => [],
        ];
    }
}
