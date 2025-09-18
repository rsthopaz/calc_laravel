<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function showForm()
    {
        return view('form');
    }

    public function submitForm(Request $request)
    {
        
        $validated = $request->validate([
            'angka1' => 'required|numeric',
            'angka2' => 'required|numeric',
            'opt'    => 'required|in:+,-,*,/',
        ]);

        $x = (float) $validated['angka1'];
        $y = (float) $validated['angka2'];
        $op = $validated['opt'];

        
        switch ($op) {
            case '+': $result = $x + $y; break;
            case '-': $result = $x - $y; break;
            case '*': $result = $x * $y; break;
            case '/':
                if ($y == 0) {
                    return back()->withErrors(['angka2' => 'Tidak bisa membagi dengan 0'])->withInput();
                }
                $result = $x / $y;
                break;
            default:
                $result = null;
        }

        
        return view('formPost', compact('x', 'y', 'op', 'result'));
    }
}
