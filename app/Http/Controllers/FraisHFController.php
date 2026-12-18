<?php

namespace App\Http\Controllers;

use App\Models\FraisHF;
use App\Services\FraisHFService;
use App\Services\FraisService;
use Exception;
use Illuminate\Http\Request;

class FraisHFController extends Controller
{
    public function listFraisHF($id)
    {
        try {
            $service = new FraisService();
            $frais = $service->getFrais($id);

            $serviceHF = new FraisHFService();
            $listeHF = $serviceHF->getListFraisHF($id);
            $totalHF = $serviceHF->getTotalHF($id);

            return view('listFraisHF', compact('frais', 'listeHF', 'totalHF'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function addFraisHF($id)
    {
        try {
            $fraisHF = new FraisHF();
            $fraisHF->id_frais = $id;

            return view('formFraisHF', compact('fraisHF'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function editFraisHF($idHF)
    {
        try {
            $serviceHF = new FraisHFService();
            $fraisHF = $serviceHF->getFraisHF($idHF);

            return view('formFraisHF', compact('fraisHF'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function validFraisHF(Request $request)
    {
        try {
            $id = $request->input('id_frais');
            $idHF = $request->input('id_fraishorsforfait');

            $serviceHF = new FraisHFService();
            if ($idHF) {
                $fraisHF = $serviceHF->getFraisHF($idHF);
            } else {
                $fraisHF = new FraisHF();
                $fraisHF->id_frais = $id;
            }

            $fraisHF->date_fraishorsforfait = $request->input('date');
            $fraisHF->lib_fraishorsforfait = $request->input('libelle');
            $fraisHF->montant_fraishorsforfait = $request->input('montant');

            $serviceHF->saveFraisHF($fraisHF);

            return redirect(route('listFraisHF', $fraisHF->id_frais));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function removeFraisHF($idHF)
    {
        try {
            $serviceHF = new FraisHFService();
            $serviceHF->deleteFraisHF($idHF);

            return back();
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
}
