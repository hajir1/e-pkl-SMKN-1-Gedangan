<?php

namespace App\Exports;

use App\Models\Tempat;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;

class TempatDataExport implements FromView
{
    public function __construct(private Request $request)
    {
    }

    public function view(): View
    {
        $sortBy = in_array(
            $this->request->input("sort_by"),
            ["nama", "kontak", "bidang_usaha", "lokasi", "created_at", "updated_at", "pembimbing_id"],
            true
        ) ? $this->request->input("sort_by") : "created_at";
        $sortOrder = strtolower((string) $this->request->input("sort_order", "desc")) === "asc" ? "asc" : "desc";

        $tempats = Tempat::with("user")
            ->when($this->request->filled("search"), function ($query) {
                $search = (string) $this->request->input("search");

                $query->where(function ($query) use ($search) {
                    $query->where("nama", "like", "%{$search}%")
                        ->orWhere("kontak", "like", "%{$search}%")
                        ->orWhere("bidang_usaha", "like", "%{$search}%")
                        ->orWhere("lokasi", "like", "%{$search}%")
                        ->orWhereHas("user", function ($query) use ($search) {
                            $query->where("name", "like", "%{$search}%");
                        });
                });
            })
            ->orderBy($sortBy, $sortOrder)
            ->get();

        return view("excel.tempat-data", compact("tempats"));
    }
}
