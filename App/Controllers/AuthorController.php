<?php

namespace App\Controllers;

use App\Models\Author;
use App\Models\Book;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthorController
 * Autori kníh, CRUD nad tabuľkou `authors` (model App\Models\Author).
 *
 *  - index  : zoznam autorov s počtom kníh (Read)
 *  - detail : autor a zoznam jeho kníh (Read, zobrazenie prepojenia)
 *  - create : pridanie autora (Create)
 *  - edit   : úprava autora (Update)
 *  - delete : zmazanie autora, ak nemá žiadne knihy (Delete)
 *
 */
class AuthorController extends BaseController
{
    /**
     * Zoznam a detail autorov je verejný. Pridávať, upravovať a mazať autorov môže len admin.
     */
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'create', 'edit', 'delete' => $this->user->isLoggedIn() && $this->user->isAdmin(),
            default => true,
        };
    }

    public function index(Request $request): Response
    {
        $authors = Author::getAll(null, [], 'name');

        $counts = [];
        foreach ($authors as $author) {
            $counts[$author->id] = Book::getCount('author_id = ?', [$author->id]);
        }

        return $this->html([
            'authors' => $authors,
            'counts' => $counts,
            'error' => $request->get('error'),
        ]);
    }

    public function detail(Request $request): Response
    {
        $author = $this->findAuthor($request->value('id'));
        $books = $author->getAllRelated(Book::class, 'author_id');

        return $this->html(['author' => $author, 'books' => $books]);
    }

    public function create(Request $request): Response
    {
        $author = new Author();

        if ($request->isPost()) {
            $this->fillAuthor($author, $request);
            $author->save();

            return $this->redirect($this->url('author.index'));
        }

        return $this->html([
            'author' => $author,
            'heading' => 'Pridať autora',
            'formUrl' => $this->url('author.create'),
        ], 'form');
    }

    public function edit(Request $request): Response
    {
        $author = $this->findAuthor($request->value('id'));

        if ($request->isPost()) {
            $this->fillAuthor($author, $request);
            $author->save();

            return $this->redirect($this->url('author.index'));
        }

        return $this->html([
            'author' => $author,
            'heading' => 'Upraviť autora',
            'formUrl' => $this->url('author.edit', ['id' => $author->id]),
        ], 'form');
    }

    /**
     * Autora s knihami nemožno zmazať, preto sa najprv skontroluje počet jeho kníh.
     */
    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $author = Author::getOne($request->post('id'));
            if ($author !== null) {
                if (Book::getCount('author_id = ?', [$author->id]) > 0) {
                    return $this->redirect($this->url('author.index', ['error' => 1]));
                }
                $author->delete();
            }
        }

        return $this->redirect($this->url('author.index'));
    }

    private function findAuthor($id): Author
    {
        $author = Author::getOne($id);
        if ($author === null) {
            throw new HttpException(404, 'Autor neexistuje.');
        }
        return $author;
    }

    private function fillAuthor(Author $author, Request $request): void
    {
        $author->setFromRequest($request, ['name', 'country']);

        $born = trim((string)$request->post('born'));
        $author->born = $born === '' ? null : (int)$born;
    }
}
