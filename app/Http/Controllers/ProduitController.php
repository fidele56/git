<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use GdImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ProduitController extends Controller
{
    private function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Requête partagée par la liste et l'export (recherche + catégorie).
     */
    private function filtered(Request $request): Builder
    {
        return Produit::with('categorie')
            ->when($request->filled('categorie'), fn ($q) => $q->where('categorie_id', $request->input('categorie')))
            ->when($request->filled('q'), fn ($q) => $q->where('nom', 'like', '%'.$request->input('q').'%'));
    }

    /**
     * Crée une miniature en mémoire pour l'insérer dans le fichier Excel.
     */
    private function thumbnail(?string $relativePath, int $maxW = 110, int $maxH = 90): ?GdImage
    {
        if (! $relativePath) {
            return null;
        }

        $full = Storage::disk('public')->path($relativePath);
        if (! is_file($full)) {
            return null;
        }

        $info = @getimagesize($full);
        if (! $info) {
            return null;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($full),
            IMAGETYPE_PNG => @imagecreatefrompng($full),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($full) : false,
            default => false,
        };

        if (! $src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $ratio = min($maxW / $w, $maxH / $h, 1);
        $nw = max(1, (int) round($w * $ratio));
        $nh = max(1, (int) round($h * $ratio));

        $dst = imagecreatetruecolor($nw, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // fond blanc pour les PNG transparents
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        return $dst;
    }

    public function index(Request $request)
    {
        $produits = $this->filtered($request)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Categorie::orderBy('nom')->get();

        return view('produits.index', compact('produits', 'categories'));
    }

    public function export(Request $request)
    {
        set_time_limit(120);
        ini_set('memory_limit', '512M');

        $produits = $this->filtered($request)->orderBy('id')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Produits');

        $headers = ['ID', 'Photo', 'Nom', 'Catégorie', 'Description', 'Créé le'];
        foreach ($headers as $i => $titre) {
            $cell = Coordinate::stringFromColumnIndex($i + 1).'1';
            $sheet->setCellValueExplicit($cell, $titre, DataType::TYPE_STRING);
        }

        $ligne = 2;
        foreach ($produits as $produit) {
            $sheet->setCellValueExplicit("A{$ligne}", $produit->id, DataType::TYPE_NUMERIC);
            // TYPE_STRING évite qu'un texte commençant par "=" soit exécuté comme formule
            $sheet->setCellValueExplicit("C{$ligne}", (string) $produit->nom, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("D{$ligne}", (string) $produit->categorie?->nom, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("E{$ligne}", (string) $produit->description, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit("F{$ligne}", $produit->created_at?->format('d/m/Y H:i') ?? '', DataType::TYPE_STRING);

            $sheet->getRowDimension($ligne)->setRowHeight(75);

            $image = $this->thumbnail($produit->photo);
            if ($image) {
                $drawing = new MemoryDrawing();
                $drawing->setName('Photo '.$produit->id);
                $drawing->setImageResource($image);
                $drawing->setRenderingFunction(MemoryDrawing::RENDERING_JPEG);
                $drawing->setMimeType(MemoryDrawing::MIMETYPE_DEFAULT);
                $drawing->setCoordinates("B{$ligne}");
                $drawing->setOffsetX(4);
                $drawing->setOffsetY(4);
                $drawing->setWorksheet($sheet);
            } else {
                $sheet->setCellValueExplicit("B{$ligne}", 'Pas de photo', DataType::TYPE_STRING);
            }

            $ligne++;
        }

        $derniere = max($ligne - 1, 1);

        // Mise en forme
        $sheet->getStyle('A1:F1')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:F1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('6D4AFF');
        $sheet->getStyle("A1:F{$derniere}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(55);
        $sheet->getColumnDimension('F')->setWidth(18);
        $sheet->getStyle("E2:E{$derniere}")->getAlignment()->setWrapText(true);

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:F{$derniere}");

        $nomFichier = 'produits-'.now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $nomFichier, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();

        if ($categories->isEmpty()) {
            return redirect()->route('categories.create')
                ->with('error', 'Crée d’abord une catégorie.');
        }

        return view('produits.form', ['produit' => new Produit, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        }

        Produit::create($data);

        return redirect()->route('produits.index')->with('status', 'Produit ajouté 🎉');
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::orderBy('nom')->get();

        return view('produits.form', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate($this->rules());

        if ($request->boolean('remove_photo') && $produit->photo) {
            Storage::disk('public')->delete($produit->photo);
            $data['photo'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($produit->photo) {
                Storage::disk('public')->delete($produit->photo);
            }
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.index')->with('status', 'Produit modifié ✅');
    }

    public function destroy(Produit $produit)
    {
        if ($produit->photo) {
            Storage::disk('public')->delete($produit->photo);
        }

        $produit->delete();

        return redirect()->route('produits.index')->with('status', 'Produit supprimé 🗑️');
    }
}