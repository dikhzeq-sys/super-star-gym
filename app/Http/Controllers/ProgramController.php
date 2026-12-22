<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgramController extends Controller
{
    private function programs()
    {
        return [
            1 => [
                'name' => 'Bodybuilding',
                'category' => 'Strength',
                'duration' => '60 Minutes',
                'price' => 40
            ],
            2 => [
                'name' => 'Cardio',
                'category' => 'Fitness',
                'duration' => '30 Minutes',
                'price' => 25
            ],
            3 => [
                'name' => 'Yoga',
                'category' => 'Relaxation',
                'duration' => '45 Minutes',
                'price' => 35
            ],
            4 => [
                'name' => 'CrossFit',
                'category' => 'Training',
                'duration' => '50 Minutes',
                'price' => 60
            ],
            5 => [
                'name' => 'Fitness',
                'category' => 'Health',
                'duration' => '40 Minutes',
                'price' => 45
            ],
        ];
    }

    public function index()
    {
        $programs = $this->programs();

        return view('programs.index', compact('programs'));
    }

    public function show(string $id)
    {
        $programs = $this->programs();

        if (!isset($programs[$id])) {
            abort(404);
        }

        $program = $programs[$id];

        return view('programs.show', compact('program'));
    }

    public function dashboard() 
    {
    $programs = $this->programs();

    $totalPrograms = count($programs);

    return view('admin.dashboard', compact('totalPrograms'));
    }
}