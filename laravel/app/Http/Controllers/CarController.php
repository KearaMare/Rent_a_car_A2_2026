<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;


class CarController extends Controller
{
    /**
     * la fonction si dessous permet de récuperer tous les elements d'une voiture present dans la base de donnée
     */
    public function getAllCar()
    {
        return view("pages.accueil", [
            "dataVehicule" => DB::table("vehicule")->join('vehicule_photo',"vehicule.id", '=','vehicule_photo.vehicule_id')->get(),
            "page" => "accueil"
        ]);
    }

    /**
     * La fonction si dessous permet de recuperer tous les elements  d'une voiture en fonction de son id present dans la base de donnée
     */
    public function getById(Request $request, string $cardId)
    {
        return view("pages.detail", [
            "dataAllVehicule" => DB::table("vehicule")->join('vehicule_photo',"vehicule.id", '=','vehicule_photo.vehicule_id')->get(),
            "dataVehicule" => DB::table("vehicule")->join("vehicule_type", "vehicule.vehicule_type_id", "=", "vehicule_type.id")->where("vehicule.id", $cardId)->first(),
            "dataPhotos" => DB::table("vehicule_photo")->where("vehicule_id", $cardId)->get(),
            "dataEquipements" => DB::table("vehicule_equipment")->join("equipment", "equipment.id", "=", "vehicule_equipment.equipment_id")->where("vehicule_equipment.vehicule_id", $cardId)->get(), "page" => "",
        ]);
    }

    /**
     * La fonction si dessous permet de récuperer les réseervation d'un véhicule en fonction de son id
     */
    public function ReservationByID(Request $request, string $cardId)
    {
        return view("pages.reservation", [
            "dataVehicule" => DB::table("vehicule")->join("vehicule_type", "vehicule.vehicule_type_id", "=", "vehicule_type.id")->where("vehicule.id", $cardId)->first(),
            "dataPhotos" => DB::table("vehicule_photo")->where("vehicule_id", $cardId)->orderBy("display_order", "desc")->get(),
            "dataReservation" => DB::table("reservation")->where("reservation.vehicule_id", $cardId)->get(),
            "page" => "reservation",
        ]);
    }

    /**
     * La fonction si dessous permet de crée une réservation en fonction du vehicule et de l'utilisateur et de la date
     */
    public function MakeAReservation(Request $request)
    {
        $params = $request->all();

        // Formater les dates du format d/m/Y vers Y-m-d pour MySQL
        $start_date = $params['start_date'] ?? null;
        $end_date = $params['end_date'] ?? null;

        if ($start_date && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $start_date)) {
            $start_date = date('Y-m-d', strtotime(str_replace('/', '-', $start_date)));
        }
        if ($end_date && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $end_date)) {
            $end_date = date('Y-m-d', strtotime(str_replace('/', '-', $end_date)));
        }

        $startDate = \Carbon\Carbon::createFromFormat('Y-m-d', $start_date);
        $endDate = \Carbon\Carbon::createFromFormat('Y-m-d', $end_date);
        $diff_in_days = $endDate->diffInDays($startDate);

        $totalPrice = 0;

        $price = DB::table("vehicule")
            ->where("id", $params['vehicule_id'])
            ->value("price_per_day");

        $totalPrice = ABS($price * $diff_in_days);

        DB::table("reservation")->insert([
            "email" => $params['email'] ?? null,
            "vehicule_id" => $params['vehicule_id'] ?? null,
            "start_date" => $start_date,
            "end_date" => $end_date,
            "created_at" => date("Y-m-d H:i:s"),
            "total_price" => $totalPrice
        ]);

        return response()->json(['message' => 'Reservation created successfully'], 201);
    }

    /**
     * La fonction si dessous permet de récuperer tous les elements d'un véhicules present dans la base de donnée pour la page catalogue
     */
    public function catalogueAllCars()
    {
        return view("pages.vehicules",
        [
            "dataVehicule" => DB::table("vehicule")->join('vehicule_photo',"vehicule.id", '=','vehicule_photo.vehicule_id')->get(),
            "page" => "catalogue"
        ]);
    }

    /**
     * La fonction si dessous permet de récuperer les voitures conforme au filtre passé par l'utilisateur
     */
    public function getCarsByFilters(Request $request) {
            $params = $request->query();

            $query = DB::table("vehicule")
                ->join("vehicule_photo", "vehicule.id", "=", "vehicule_photo.vehicule_id")
                ->join("vehicule_type", "vehicule.vehicule_type_id", "=", "vehicule_type.id");

            if (!empty($params['cars'])) {
                $cars = explode('+', $params['cars']);
                // Ignore filter if any selected value starts with 'all'
                if (!collect($cars)->contains(fn($val) => str_starts_with(strtolower($val), 'all'))) {
                    $query->whereIn("vehicule_type.name", $cars);
                }
            }

            if (!empty($params['energy'])) {
                $energy = explode('+', $params['energy']);
                // Ignore filter if any selected value starts with 'all'
                if (!collect($energy)->contains(fn($val) => str_starts_with(strtolower($val), 'all'))) {
                    $query->whereIn("fuel_type", $energy);
                }
            }

            if (!empty($params['gear'])) {
                $gear = explode('+', $params['gear']);
                // Ignore filter if any selected value starts with 'all'
                if (!collect($gear)->contains(fn($val) => str_starts_with(strtolower($val), 'all'))) {
                    $query->whereIn("transmission", $gear);
                }
            }

            $dataVehicule = $query->get();
            return response()->json(['cars' => $dataVehicule], 201);
    }

}
