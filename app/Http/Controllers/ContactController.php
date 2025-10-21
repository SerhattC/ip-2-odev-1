<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([

            'isim' => 'required|string|max:20',
            'soyisim' => 'required|string|max:20',
            'tcKimlik' => 'required|numeric|digits:11',
            'dogumTarihi' => 'required|date',
            'cinsiyet' => 'required',
            'medeniDurumu' => 'required',
            'cocuk' => 'nullable|integer',
            'adres' => 'required|string|max:300',
            'adres2' => 'nullable|string|max:300',
            'e_posta' => 'required|email',
            'cepTel' => 'required|digits:11',
            'evTel' => 'nullable|digits_between:7,10',
            'askerlik' => 'required',
            'ehliyet' => 'required|string',
            'universite' => 'required|string|max:100',
            'universiteBolum' => 'required|string|max:100',
            'universiteMezuniyet' => 'required|date',
            'lise' => 'required|string|max:100',
            'liseMezuniyet' => 'required|date|before:universiteMezuniyet',
            'lise_ortalama' => 'required|string|min:0,max:100',
            'yabanci_dil' => 'required',
            'gano' => 'required|numeric|between:1.0,4.0',

            'sonSirket' => 'required|string|max:100',
            'sonPozisyon' => 'required|string|max:100',
            'ayrilis_tarihi' => 'nullable|date',
            'ayrilis_nedeni' => 'nullable|string|max:500',
            'pozisyon' => 'required|string|max:100',
            'ucret' => 'required|numeric|min:0',
            'referans1' => 'required|string',
            'referans1_Tel' => 'required|digits:11',
            'referans1_unvan' => 'required|string',
            'referans2' => 'nullable|string',
            'referans2_Tel' => 'nullable|digits:11',
            'referans2_unvan' => 'nullable|string',
            'deneyim_suresi' => 'nullable|numeric',
            'kariyer_hedefi' => 'nullable|string|max:300',
            'esneklik' => 'nullable',
            'kisisel_site' => 'nullable|url',
            'hobiler' => 'nullable',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:4096',
        ]);

        return back()
            ->with('success', 'Başvurunuz başarıyla gönderilmiştir.');
    }
}
