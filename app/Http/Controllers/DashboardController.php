<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    private string $baseUrl = "http://127.0.0.1:8001/api";

    public function index(): View
    {
        $responseCustomers = Http::get("{$this->baseUrl}/customers");
        $allCustomers = $responseCustomers->successful() ? $responseCustomers->json("data") : [];
        $customers = array_slice($allCustomers, 0, 5);
        $totalCustomers = count($allCustomers);
        $responseServices = Http::get("{$this->baseUrl}/services");
        $totalServices = $responseServices->successful() ? count($responseServices->json("data") ?? []) : 0;
        $responseSubscriptions = Http::get("{$this->baseUrl}/subscriptions");
        $totalSubscriptions = $responseSubscriptions->successful() ? count($responseSubscriptions->json("data") ?? []) : 0;
        return view("dashboard", [
            "customers" => $customers,
            "totalCustomers" => $totalCustomers,
            "totalServices" => $totalServices,
            "totalSubscriptions" => $totalSubscriptions
        ]);
    }
}