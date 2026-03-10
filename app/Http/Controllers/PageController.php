<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function accueil()
    {
        $articles = [
            [
                'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=600',
                'titre' => 'Première activité',
                'texte' => 'Petit texte de présentation pour la première activité de l\'école.',
                'url' => '#',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600',
                'titre' => 'Deuxième activité',
                'texte' => 'Petit texte de présentation pour la deuxième activité de l\'école.',
                'url' => '#',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=600',
                'titre' => 'Troisième activité',
                'texte' => 'Petit texte de présentation pour la troisième activité de l\'école.',
                'url' => '#',
            ],
        ];

        return view('accueil', compact('articles'));
    }

    public function presentation()
    {
        return view('presentation');
    }

    public function resultats()
    {
        $notes = [
            ['nom' => 'Aicha Saoud', 'note' => 19],
            ['nom' => 'Mohamed Farid', 'note' => 17],
            ['nom' => 'Mohamed Ali', 'note' => 16],
            ['nom' => 'Ahmed Benani', 'note' => 14],
            ['nom' => 'Yousra Tali', 'note' => 14],
            ['nom' => 'Sarah Hassouni', 'note' => 13],
            ['nom' => 'Aicha Shri', 'note' => 10],
            ['nom' => 'Samira Halim', 'note' => 9],
            ['nom' => 'Noura Attaoui', 'note' => 7],
            ['nom' => 'Imane Tazi', 'note' => 7],
            ['nom' => 'Rachid Idriss', 'note' => 6],
        ];

        return view('resultats', compact('notes'));
    }

    public function contact()
    {
        return view('contact');
    }
}