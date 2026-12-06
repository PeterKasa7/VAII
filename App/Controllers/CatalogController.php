<?php

namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CatalogController
 * Katalóg kníh s CRUD operáciami nad tabuľkou `books` (model App\Models\Book).
 *
 *  - index  : zoznam kníh (Read)
 *  - create : formulár a uloženie novej knihy (Create)
 *  - edit   : formulár a uloženie zmien knihy (Update)
 *  - delete : zmazanie knihy (Delete)
 *
 */
class CatalogController extends BaseController
{
    /**
     * Zoznam kníh si môže pozrieť ktokoľvek. Pridávať, upravovať a mazať knihy môže len admin.
     * Kontrola prebieha na serveri, takže platí aj pri priamom zadaní URL alebo odoslaní POST.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'create', 'edit', 'delete' => $this->user->isLoggedIn() && $this->user->isAdmin(),
            default => true,
        };
    }

    /**
     * Zobrazí zoznam kníh načítaný z databázy (pohľad App/Views/Catalog/index.view.php).
     */
    public function index(Request $request): Response
    {
        $books = Book::getAll(null, [], 'title');

        // mená autorov (id => meno) pre zobrazenie prepojenia kniha -> autor
        $authors = [];
        foreach (Author::getAll() as $author) {
            $authors[$author->id] = $author->name;
        }

        return $this->html(['books' => $books, 'authors' => $authors]);
    }

    /**
     * GET zobrazí prázdny formulár, POST uloží novú knihu a presmeruje na zoznam.
     */
    public function create(Request $request): Response
    {
        $book = new Book();

        if ($request->isPost()) {
            $this->fillBook($book, $request);
            $book->save();

            return $this->redirect($this->url('catalog.index'));
        }

        return $this->html([
            'book' => $book,
            'authors' => Author::getAll(null, [], 'name'),
            'heading' => 'Pridať knihu',
            'formUrl' => $this->url('catalog.create'),
        ], 'form');
    }

    /**
     * GET zobrazí formulár s údajmi knihy, POST uloží zmeny a presmeruje na zoznam.
     */
    public function edit(Request $request): Response
    {
        $book = Book::getOne($request->value('id'));
        if ($book === null) {
            throw new HttpException(404, 'Kniha neexistuje.');
        }

        if ($request->isPost()) {
            $this->fillBook($book, $request);
            $book->save();

            return $this->redirect($this->url('catalog.index'));
        }

        return $this->html([
            'book' => $book,
            'authors' => Author::getAll(null, [], 'name'),
            'heading' => 'Upraviť knihu',
            'formUrl' => $this->url('catalog.edit', ['id' => $book->id]),
        ], 'form');
    }

    /**
     * Zmaže knihu (len cez POST, aby ju nezmazal obyčajný odkaz) a presmeruje na zoznam.
     */
    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $book = Book::getOne($request->post('id'));
            if ($book !== null) {
                $book->delete();
            }
        }

        return $this->redirect($this->url('catalog.index'));
    }

    /**
     * Prenesie údaje z formulára do modelu. Text sa načíta pomocou ORM (setFromRequest), číselný rok
     * a zaškrtávacie políčko sa prevádzajú ručne, lebo prázdne pole alebo nezaškrtnutý checkbox
     * nemajú v požiadavke hodnotu.
     */
    private function fillBook(Book $book, Request $request): void
    {
        $book->setFromRequest($request, ['title', 'genre']);
        $book->author_id = (int)$request->post('author_id');

        $year = trim((string)$request->post('year'));
        $book->year = $year === '' ? null : (int)$year;
        $book->available = $request->post('available') ? 1 : 0;
    }
}
