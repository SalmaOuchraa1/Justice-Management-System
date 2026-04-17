<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetenuRequest;
use App\Models\Detenu;
use App\Models\Reduction;
use App\Models\SituationPenale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class DetenuController extends Controller
{
    public function index(Request $request) {
        $query = Detenu::with(['situationPenale', 'reductions']);
        if ($request->filled('search')||($request->filled('date_debut') && $request->filled('date_fin'))) {
            $detenus = $query->where(function($e) use ($request) {
                if ($request->filled('search')) {
                    $search = $request->search;
                    $e->where('nom_complet', 'like', "%{$search}%")->orWhere('num_ecrou', 'like', "%{$search}%");
                }
                if ($request->filled('date_debut') && $request->filled('date_fin')) {
                    $e->whereBetween('date_debut_peine', [$request->date_debut, $request->date_fin]);
                }
            })->get();
            $isSearch = true;
        } else {
            $detenus = $query->paginate(3);
            $isSearch = false;
        }
        return view('detenus.index', ['detenus' => $detenus, 'isSearch' => $isSearch]);
    }

    public function create() {
        $situationpenale = SituationPenale::all();
        $reductions = Reduction::all();
        return view('detenus.create',['situationpenale'=>$situationpenale,'reductions'=>$reductions]);
    }

    public function store(StoreDetenuRequest $request) {
        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['user_id']=auth()->id();
            $detenu = Detenu::create($data);
            $detenu->situationPenale()->create([
                'etat_penal'  => $request->etat_penal,
                'recidive'    => $request->recidive,
                'infractions' => $request->infractions,
            ]);
            if ($request->filled('annees')||$request->filled('mois')||$request->filled('jours')) {
                $reduction = new Reduction([
                    'detenu_id' => $detenu->id,
                    'annees'    => $request->annees ?? 0,
                    'mois'      => $request->mois ?? 0,
                    'jours'     => $request->jours ?? 0,
                ]);
                $reduction->date_sortie_finale = $reduction->calculeNewDate($detenu->date_fin_initiale);
                $reduction->save();
            }
        });
        return redirect()->route('detenus.index')->with('success', 'تمت الإضافة بنجاح!');
    }

    public function exportPDF(Request $request) {
        $query = Detenu::with(['situationPenale', 'reductions']);
        if ($request->filled('search') || ($request->filled('date_debut') && $request->filled('date_fin'))) {
            $query->where(function($e) use ($request) {
                if ($request->filled('search')) {
                    $search = $request->search;
                    $e->where('nom_complet', 'like', "%{$search}%")
                    ->orWhere('num_ecrou', 'like', "%{$search}%");
                }
                if ($request->filled('date_debut') && $request->filled('date_fin')) {
                    $e->whereBetween('date_debut_peine', [$request->date_debut, $request->date_fin]);
                }
            });
        }
        $data = $query->latest()->get();
        $html = view('detenus.pdf',['data'=>$data])->render();
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'autoArabic' => true,
            'autoLangToFont' => true,
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
        ]);
        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);
        $pdfContent = $mpdf->Output('', 'S');
        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="liste_detenus_' . date('Y-m-d') . '.pdf"');
    }

    public function edit(string $id) {
         $detenu = Detenu::with(['situationPenale', 'reductions'])->findOrFail($id);
        return view('detenus.edit', compact('detenu'));
    }

    public function update(Request $request, string $id) {
        $detenu = Detenu::findOrFail($id);
        DB::transaction(function () use ($request, $detenu) {
            $detenu->update($request->all());
            $detenu->situationPenale()->updateOrCreate(
                ['detenu_id' => $detenu->id],
                [
                    'etat_penal'  => $request->etat_penal,
                    'recidive'    => $request->recidive,
                    'infractions' => $request->infractions,
                ]
            );
            if ($request->filled('annees') || $request->filled('mois') || $request->filled('jours')) {
                $reduction = $detenu->reductions()->latest()->first() ?: new Reduction(['detenu_id' => $detenu->id]);
                $reduction->annees = $request->annees ?? 0;
                $reduction->mois = $request->mois ?? 0;
                $reduction->jours = $request->jours ?? 0;
                $reduction->date_sortie_finale = $reduction->calculeNewDate($detenu->date_fin_initiale);
                $reduction->save();
            }
        });
        return redirect()->route('detenus.index')->with('success', 'تم تحديث البيانات بنجاح');
    }

    public function destroy(string $id) {
         $detenu = Detenu::findOrFail($id);
        $detenu->delete();
        return redirect()->route('detenus.index')->with('success', 'تم حذف السجين بنجاح');
    }

    public function archive() {
        $detenus = Detenu::onlyTrashed()->get();
     return view('detenus.archive', compact('detenus'));
    }

    public function restore($id) {
        $detenu = Detenu::withTrashed()->findOrFail($id);
        $detenu->restore();
        return redirect()->route('detenus.index')->with('success', 'تم استرجاع السجين بنجاح');
    }

    public function forceDelete($id) {
        $detenu = Detenu::withTrashed()->findOrFail($id);
        $detenu->forceDelete();
        return redirect()->back()->with('success', 'تم الحذف النهائي');
    }
}

