<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;

#[Route('/book')]
final class BookController extends AbstractController
{
    #[Route(name: 'app_book_index', methods: ['GET'])]
    public function index(BookRepository $bookRepository): Response
    {
        return $this->render('book/index.html.twig', [
            'books' => $bookRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_book_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $coverFile = $form->get('coverFile')->getData();
            if ($coverFile) {
                $fileName = $this->uploadCover($coverFile, $slugger);
                if ($fileName === null) {
                    $this->addFlash('danger', 'Не удалось загрузить обложку');
                    return $this->redirectToRoute('app_book_new');
                }
                $book->setCover($fileName);
            }

            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Книга «' . $book->getTitle() . '» успешно создана');

            return $this->redirectToRoute('app_book_index');
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash('danger', 'Форма содержит ошибки, проверьте введённые данные');
        }

        return $this->render('book/new.html.twig', [
            'book' => $book,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_book_show', methods: ['GET'])]
    public function show(Book $book): Response
    {
        return $this->render('book/show.html.twig', ['book' => $book]);
    }

    #[Route('/{id}/edit', name: 'app_book_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Book $book, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $coverFile = $form->get('coverFile')->getData();
            if ($coverFile) {
                $fileName = $this->uploadCover($coverFile, $slugger);
                if ($fileName === null) {
                    $this->addFlash('danger', 'Не удалось загрузить обложку');
                    return $this->redirectToRoute('app_book_edit', ['id' => $book->getId()]);
                }
                $this->removeCover($book->getCover());
                $book->setCover($fileName);
            }

            $em->flush();

            $this->addFlash('success', 'Книга «' . $book->getTitle() . '» обновлена');

            return $this->redirectToRoute('app_book_index');
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash('danger', 'Форма содержит ошибки, проверьте введённые данные');
        }

        return $this->render('book/edit.html.twig', [
            'book' => $book,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_book_delete', methods: ['POST'])]
    public function delete(Request $request, Book $book, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $book->getId(), $request->getPayload()->getString('_token'))) {
            $title = $book->getTitle();
            $this->removeCover($book->getCover());
            $em->remove($book);
            $em->flush();

            $this->addFlash('warning', 'Книга «' . $title . '» удалена');
        } else {
            $this->addFlash('danger', 'Недействительный токен безопасности');
        }

        return $this->redirectToRoute('app_book_index');
    }

    private function uploadCover(UploadedFile $file, SluggerInterface $slugger): ?string
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = $slugger->slug($originalName);
        $newName = $safeName . '-' . uniqid() . '.' . $file->guessExtension();

        try {
            $file->move($this->getParameter('covers_directory'), $newName);
        } catch (FileException $e) {
            return null;
        }

        return $newName;
    }

    private function removeCover(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }

        $path = $this->getParameter('covers_directory') . '/' . $fileName;
        $filesystem = new Filesystem();
        if ($filesystem->exists($path)) {
            $filesystem->remove($path);
        }
    }
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function home(): RedirectResponse
    {
        return $this->redirectToRoute('app_book_index');
    }
}