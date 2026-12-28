<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Historique;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $action = $request->query('action');
        $statut = $request->query('statut');
        $q = trim((string) $request->query('q', ''));

        $query = Historique::with(['activite.mandat.organisation', 'utilisateur.role'])
            ->orderByDesc('date_action');

        if ($action) {
            $query->where('action', $action);
        }

        if ($statut) {
            $query->where('nouveau_statut', $statut);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('activite', fn ($a) => $a->where('titre', 'ILIKE', "%{$q}%"))
                    ->orWhereHas('utilisateur', fn ($u) => $u->where('nom', 'ILIKE', "%{$q}%")
                        ->orWhere('prenom', 'ILIKE', "%{$q}%")
                        ->orWhere('email', 'ILIKE', "%{$q}%"));
            });
        }

        $historiques = $query->paginate(25)->withQueryString();

        $total = Historique::count();
        $actions = Historique::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.historique.index', compact(
            'historiques',
            'total',
            'actions',
            'action',
            'statut',
            'q'
        ));
    }
}
