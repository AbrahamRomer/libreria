<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::orderBy('created_at', 'desc')->paginate(8);
        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        return view('libros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'busqueda' => 'required|string'
        ]);

        $busqueda = trim($request->input('busqueda'));

        // Detectar ISBN
        if (preg_match('/^[0-9Xx\-]+$/', $busqueda)) {
            $info = $this->buscarLibroPorISBN($busqueda);
            if (!$info) {
                return redirect()->back()->with('error', 'No se encontró información del ISBN.');
            }

            $isbn = preg_replace('/[^0-9Xx]/','', $busqueda);

            if ($isbn && Libro::where('isbn', $isbn)->exists()) {
                return redirect()->back()->with('error', 'Este libro ya está registrado.');
            }

            $this->guardarLibro($info, $isbn);

            return redirect()->route('libros.index')->with('success', 'Libro registrado correctamente.');

        } else {
            $resultados = $this->buscarLibroPorTitulo($busqueda);
            if (!$resultados) {
                return redirect()->back()->with('error', 'No se encontraron libros con ese título.');
            }

            return view('libros.resultados', [
                'resultados' => array_slice($resultados, 0, 6),
                'busqueda' => $busqueda
            ]);
        }
    }

    private function guardarLibro($info, $isbn = null)
    {
        $titulo = $info['title'] ?? 'Sin título';

        $autor = 'Desconocido';
        if (isset($info['authors']) && is_array($info['authors'])) {
            $autor = implode(', ', $info['authors']);
        } elseif (isset($info['authors']) && is_string($info['authors'])) {
            $autor = $info['authors'];
        }

        $editorial = $info['publisher'] ?? 'Desconocido';
        $fecha_publicacion = $info['publishedDate'] ?? 'Desconocida';
        $descripcion = $info['description'] ?? '';
        $portada_url = $info['imageLinks']['thumbnail'] ?? null;

        // 🔥 Información de lectura y descarga
        $buyLink = $info['saleInfo']['buyLink'] ?? null;
        $webReaderLink = $info['accessInfo']['webReaderLink'] ?? null;
        $viewability = $info['accessInfo']['viewability'] ?? '';
        $pdfAvailable = $info['accessInfo']['pdf']['isAvailable'] ?? false;
        $epubAvailable = $info['accessInfo']['epub']['isAvailable'] ?? false;

        $es_leible = in_array($viewability, ['FULL_PUBLIC_DOMAIN','FULL_VIEW']);
        $es_descargable = $pdfAvailable || $epubAvailable;

        return Libro::create([
            'isbn' => $isbn ?: null,
            'titulo' => $titulo,
            'autor' => $autor,
            'editorial' => $editorial,
            'fecha_publicacion' => $fecha_publicacion,
            'descripcion' => $descripcion,
            'portada_url' => $portada_url,
            'stock' => 1,
            'es_gratuito' => $es_descargable,
            'link_descarga' => $es_descargable ? $webReaderLink : null,
            'link_compra' => $buyLink,
        ]);
    }

    private function buscarLibroPorISBN($isbn)
    {
        $response = Http::get("https://www.googleapis.com/books/v1/volumes?q=isbn:{$isbn}");
        if ($response->ok() && isset($response->json()['items'][0])) {
            return $response->json()['items'][0];
        }
        return null;
    }

    private function buscarLibroPorTitulo($titulo)
    {
        $resultados = [];
        $response = Http::get("https://www.googleapis.com/books/v1/volumes?q=intitle:" . urlencode($titulo));
        if ($response->ok() && isset($response->json()['items'])) {
            foreach ($response->json()['items'] as $item) {
                $resultados[] = $item;
            }
        }
        return $resultados ?: null;
    }

    public function registrarSeleccion(Request $request)
    {
        $info = json_decode($request->input('info'), true);
        $isbn = $info['volumeInfo']['industryIdentifiers'][0]['identifier'] ?? null;

        if ($isbn && Libro::where('isbn', $isbn)->exists()) {
            return redirect()->route('libros.index')->with('error','Este libro ya está registrado.');
        }

        $this->guardarLibro($info['volumeInfo'], $isbn);

        return redirect()->route('libros.index')->with('success', 'Libro registrado correctamente.');
    }

    public function show(Libro $libro)
    {
        return view('libros.show', compact('libro'));
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();
        return redirect()->route('libros.index')->with('success','Libro eliminado.');
    }
}
