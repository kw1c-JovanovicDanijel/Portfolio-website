<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Toon alle projecten
     */
    public function index()
    {
        $projects = [
            [
                'id' => 1,
                'title' => 'Chocolate Factory',
                'description' => 'Stage project met interactieve apps op tablets.'
            ],
            [
                'id' => 2,
                'title' => 'Lamna',
                'description' => 'Tijdens mijn stage werkte ik aan Lamna, een platform voor het beheren van vrijwilligers.',
            ],
            [
                'id' => 3,
                'title' => 'Vrijwilligersportaal',
                'description' => 'Een portaal voor vrijwilligers gebouwd tijdens mijn stageperiode.'
            ]
        ];

        return view('pages.projects', compact('projects'));
    }

    /**
     * Toon 1 project (detail pagina)
     */
    public function show($id)
    {
        $projects = [
            1 => [
                'title' => 'Chocolate Factory',
                'description' => 'Ik werkte aan interactieve games op tablets tijdens mijn stage.',
            ],
            2 => [
                'title' => 'Lamna',
                'description' => 'Tijdens mijn stage werkte ik aan Lamna, een platform voor het beheren van vrijwilligers.',
            ],
            3 => [
                'title' => 'Vrijwilligersportaal',
                'description' => 'Een portaal voor vrijwilligers gebouwd tijdens mijn stageperiode.',
            ]
        ];

        // check of project bestaat
        if (!isset($projects[$id])) {
            abort(404);
        }

        $project = $projects[$id];

        return view('pages.project-detail', compact('project'));
    }
}
