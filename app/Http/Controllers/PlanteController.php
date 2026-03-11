<?php


namespace App\Http\Controllers;

use App\Models\Plante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Pour gérer les fichiers

class PlanteController extends Controller
{
    // Afficher toutes les plantes
    public function index()
    {
        return response()->json(Plante::all());
    }

    // Ajouter une plante avec image
    public function store(Request $request)
    {
        // 1. Validation stricte
        $validated = $request->validate([
            'nom_commun' => 'required|string|max:255',
            'nom_scientifique' => 'nullable|string|max:255',
            'description_medicale' => 'required|string',
            'latitude' => 'required|string',
            'longitude' => 'required|string',
            'district' => 'required|string',
            'maladies_liees' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        $imagePath = null;

        // 2. Gestion de l'upload
        if ($request->hasFile('image')) {
            // Enregistre dans storage/app/public/plantes
            // Laravel génère un nom unique automatiquement (ex: a7k2...jpg)
            $imagePath = $request->file('image')->store('plantes', 'public');
        }

        // 3. Création en base de données
        $plante = Plante::create([
            'nom_commun' => $validated['nom_commun'],
            'nom_scientifique' => $validated['nom_scientifique'],
            'description_medicale' => $validated['description_medicale'],
            'maladies_liees' => $validated['maladies_liees'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'district' => $validated['district'],
            'image_url' => $imagePath, // On stocke "plantes/nom_image.jpg"
        ]);

        return response()->json([
            'message' => 'Plante ajoutée avec succès !',
            'plante' => $plante
        ], 201);
    }

    // Supprimer une plante (et son image physique !)
    public function destroy($id)
    {
        $plante = Plante::find($id);
        if (!$plante) return response()->json(['message' => 'Plante introuvable'], 404);

        // Supprime l'image du dossier storage si elle existe
        if ($plante->image_url) {
            Storage::disk('public')->delete($plante->image_url);
        }

        $plante->delete();
        return response()->json(['message' => 'Plante supprimée']);
    }
    // app/Http/Controllers/PlanteController.php

public function update(Request $request, $id)
{
    // 1. Trouver la plante ou renvoyer une erreur 404
    $plante = Plante::findOrFail($id);

    // 2. Valider les données (adapter les noms aux champs de ta base)
    $request->validate([
        'nom_commun' => 'required|string|max:255',
        'description_medicale' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
    ]);

    // 3. Gérer l'image si une nouvelle est téléchargée
    if ($request->hasFile('image')) {
        // Optionnel : Supprimer l'ancienne image du stockage
        if ($plante->image_url && \Storage::disk('public')->exists($plante->image_url)) {
            \Storage::disk('public')->delete($plante->image_url);
        }

        // Stocker la nouvelle image
        $path = $request->file('image')->store('plantes', 'public');
        $plante->image_url = $path;
    }

    // 4. Mettre à jour les autres champs
    $plante->nom_commun = $request->nom_commun;
    $plante->nom_scientifique = $request->nom_scientifique;
    $plante->description_medicale = $request->description_medicale;
    $plante->maladies_liees = $request->maladies_liees;
    $plante->latitude = $request->latitude;
    $plante->longitude = $request->longitude;
    $plante->district = $request->district;


    $plante->save();

    return response()->json([
        'message' => 'Plante mise à jour avec succès !',
        'plante' => $plante
    ]);
}
public function getMapData() {
    return response()->json(\App\Models\Plante::all(['id', 'nom_commun', 'latitude', 'longitude', 'district', 'image_url']));
}
}
