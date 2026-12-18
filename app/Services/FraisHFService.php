<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\FraisHF;
use Illuminate\Database\QueryException;

class FraisHFService
{
    public function getListFraisHF($id)
    {
        try {
            $liste = FraisHF::query()
                ->where('id_frais', '=', $id)
                ->orderBy('date_fraishorsforfait', 'desc')
                ->get();
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
        return $liste;
    }

    public function getFraisHF($idHF)
    {
        try {
            $fraisHF = FraisHF::query()->find($idHF);
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
        return $fraisHF;
    }

    public function saveFraisHF(FraisHF $fraisHF)
    {
        try {
            $fraisHF->save();
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'enregistrement dans la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function deleteFraisHF($idHF)
    {
        try {
            $fraisHF = FraisHF::query()->find($idHF);
            $fraisHF->delete();
        } catch (QueryException $exception) {
            $userMessage = "Erreur de suppression dans la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getTotalHF($id)
    {
        try {
            $total = FraisHF::query()->where('id_frais', '=', $id)->sum('montant_fraishorsforfait');
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
        return $total;
    }
}
