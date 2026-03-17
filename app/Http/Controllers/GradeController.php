<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function calculate(Request $request)
    {
        $score = $request->input('score');
        $mid = $request->input('midterm_score');
        $final = $request->input('final_score');

        $total = $score + $mid + $final;

        if ($total >= 80) {
            $grade = "A";
            $gradePoint = "4.0";
        }
        else if ($total >= 75) {
            $grade = "B+";
            $gradePoint = "3.5";
        }
        else if ($total >= 70) {
            $grade = "B";
            $gradePoint = "3.0";
        }
        else if ($total >= 65) {
            $grade = "C+";
            $gradePoint = "2.5";
        }
        else if ($total >= 60) {
            $grade = "C";
            $gradePoint = "2.0";
        }
        else if ($total >= 55) {
            $grade = "D+";
            $gradePoint = "1.5";
        }
        else if ($total >= 50) {
            $grade = "D";
            $gradePoint = "1.0";
        }
        else {
            $grade = "F";
            $gradePoint = "0.0";
        }

        return view('grade', compact('total', 'grade', 'gradePoint'));
    }
}
