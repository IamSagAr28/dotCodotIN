<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class EnrollmentController extends Controller
{
    public function show($course)
    {
        $courseFees = [

            'core-java' => [
                'fees' => 25000,
                'discount' => 20
            ],

            'mean-fullstack' => [
                'fees' => 60000,
                'discount' => 25
            ],

            'mern-fullstack' => [
                'fees' => 55000,
                'discount' => 20
            ],

            'digital-marketing' => [
                'fees' => 60000,
                'discount' => 15
            ],

            'data-science' => [
                'fees' => 70000,
                'discount' => 30
            ],

            'aws' => [
                'fees' => 40000,
                'discount' => 15
            ],

        ];


        // Selected course fee
        $selectedCourse = $courseFees[$course] ?? [
            'fees' => 15000,
            'discount' => 10
        ];


        $fees = $selectedCourse['fees'];
        $discount = $selectedCourse['discount'];

        $feesAfterDiscount = $fees - ($fees * ($discount / 100));


        // Course name display
        $courseMappings = [

            'ds-algorithms' => 'Data Structures & Algorithms',
            'ceh-cyber-security' => 'CEH Training',
            'cissp-cyber-security' => 'CISSP Training',
            'mern-fullstack' => 'MERN Stack Development',
            'mean-fullstack' => 'MEAN Stack Development',
            'vlsi-internship' => 'VLSI Internship',
            'iot-internship' => 'IoT Internship',
            'core-java' => 'Core Java',
            'digital-marketing' => 'Digital Marketing',
            'data-science' => 'Data Science',
            'aws' => 'AWS Training',

        ];


        $courseName = $courseMappings[$course] 
            ?? ucwords(str_replace('-', ' ', $course));


        return view('enroll', compact(
            'courseName',
            'fees',
            'discount',
            'feesAfterDiscount'
        ));
    }


    public function submit(Request $request)
    {
        $validated = $request->validate([

            'course' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'experience' => 'nullable|string|max:100',
            // 'terms' => 'accepted',

        ]);

        Student::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'course' => $validated['course'],
            'experience' => $request->input('experience'),
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Registration submitted successfully! Our team will contact you soon.'
        );
    }


    public function students()
{
    $students = Student::latest()->get();

    return view('students.index', compact('students'));
}

// public function updateStatus(Request $request, $id)
// {
//     $request->validate([
//         'status' => 'required|in:pending,approved,rejected,completed',
//     ]);

//     $student = Student::findOrFail($id);

//     $student->update([
//         'status' => $request->status,
//     ]);

//     return redirect()
//         ->route('students.list')
//         ->with('success', 'Student status updated successfully!');
// }
}