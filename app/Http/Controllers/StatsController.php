<?php

namespace App\Http\Controllers;

use App\Models\Plante;
use App\Models\User; // Assurez-vous que vos clients sont dans la table User
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function getDashboardStats()
    {
        // On compte les entrées dans chaque table
        $totalPlantes = Plante::count();
        
        $totalClients = User::where('role', 'client')->count();

        return response()->json([
            'plantes_count' => $totalPlantes,
            'clients_count' => $totalClients,
        ]);
    }
}