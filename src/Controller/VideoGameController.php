<?php

namespace App\Controller;

use App\Entity\VideoGame;
use App\Entity\Genre;
use App\Entity\Developer;
use App\Form\VideoGameType;
use App\Repository\VideoGameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/video/game')]
final class VideoGameController extends AbstractController
{
    #[Route('/', name: 'app_video_game_index', methods: ['GET'])]
    public function index(VideoGameRepository $videoGameRepository): Response
    {
        return $this->render('video_game/index.html.twig', [
            'video_games' => $videoGameRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_video_game_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        KernelInterface $kernel
    ): Response {
        $videoGame = new VideoGame();

        $form = $this->createForm(VideoGameType::class, $videoGame);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $genreName = trim((string) $form->get('genre')->getData());
            $developerName = trim((string) $form->get('developer')->getData());

            /** @var UploadedFile|null $uploadedImage */
            $uploadedImage = $form->get('image')->getData();

            $imageName = $this->findExistingImage($uploadedImage, $kernel);

            if ($genreName === '') {
                $form->get('genre')->addError(
                    new FormError('Введите жанр игры')
                );
            }

            if ($developerName === '') {
                $form->get('developer')->addError(
                    new FormError('Введите разработчика')
                );
            }

            if ($imageName === null) {
                $form->get('image')->addError(
                    new FormError('Выберите существующую фотографию из папки проекта')
                );
            }

            if (!$form->isValid()) {
                return $this->render('video_game/new.html.twig', [
                    'video_game' => $videoGame,
                    'form' => $form,
                ]);
            }

            $genre = $entityManager->getRepository(Genre::class)
                ->findOneBy(['name' => $genreName]);

            if (!$genre) {
                $genre = new Genre();
                $genre->setName($genreName);
                $entityManager->persist($genre);
            }

            $developer = $entityManager->getRepository(Developer::class)
                ->findOneBy(['name' => $developerName]);

            if (!$developer) {
                $developer = new Developer();
                $developer->setName($developerName);
                $entityManager->persist($developer);
            }

            $videoGame->setGenre($genre);
            $videoGame->setDeveloper($developer);
            $videoGame->setImage($imageName);

            $entityManager->persist($videoGame);
            $entityManager->flush();

            $this->addFlash('success', 'Игра добавлена!');

            return $this->redirectToRoute('app_video_game_index');
        }

        return $this->render('video_game/new.html.twig', [
            'video_game' => $videoGame,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_video_game_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        VideoGame $videoGame,
        EntityManagerInterface $entityManager,
        KernelInterface $kernel
    ): Response {
        $form = $this->createForm(VideoGameType::class, $videoGame);

        $form->get('genre')->setData($videoGame->getGenre()->getName());
        $form->get('developer')->setData($videoGame->getDeveloper()->getName());

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $genreName = trim((string) $form->get('genre')->getData());
            $developerName = trim((string) $form->get('developer')->getData());

            /** @var UploadedFile|null $uploadedImage */
            $uploadedImage = $form->get('image')->getData();

            $imageName = $videoGame->getImage();

            if ($uploadedImage !== null) {
                $imageName = $this->findExistingImage($uploadedImage, $kernel);
            }

            if ($genreName === '') {
                $form->get('genre')->addError(
                    new FormError('Введите жанр игры')
                );
            }

            if ($developerName === '') {
                $form->get('developer')->addError(
                    new FormError('Введите разработчика')
                );
            }

            if ($imageName === null || !$this->isExistingImage($imageName, $kernel)) {
                $form->get('image')->addError(
                    new FormError('Фотография не найдена в папке проекта')
                );
            }

            if (!$form->isValid()) {
                return $this->render('video_game/edit.html.twig', [
                    'video_game' => $videoGame,
                    'form' => $form,
                ]);
            }

            $genre = $entityManager->getRepository(Genre::class)
                ->findOneBy(['name' => $genreName]);

            if (!$genre) {
                $genre = new Genre();
                $genre->setName($genreName);
                $entityManager->persist($genre);
            }

            $developer = $entityManager->getRepository(Developer::class)
                ->findOneBy(['name' => $developerName]);

            if (!$developer) {
                $developer = new Developer();
                $developer->setName($developerName);
                $entityManager->persist($developer);
            }

            $videoGame->setGenre($genre);
            $videoGame->setDeveloper($developer);
            $videoGame->setImage($imageName);

            $entityManager->flush();

            $this->addFlash('success', 'Игра обновлена!');

            return $this->redirectToRoute('app_video_game_index');
        }

        return $this->render('video_game/edit.html.twig', [
            'video_game' => $videoGame,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_video_game_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        VideoGame $videoGame,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete' . $videoGame->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $entityManager->remove($videoGame);
            $entityManager->flush();

            $this->addFlash('success', 'Игра удалена!');
        } else {
            $this->addFlash('error', 'Ошибка при удалении игры!');
        }

        return $this->redirectToRoute('app_video_game_index');
    }

    private function findExistingImage(
        ?UploadedFile $uploadedImage,
        KernelInterface $kernel
    ): ?string {
        if ($uploadedImage === null || !$uploadedImage->isValid()) {
            return null;
        }

        $extension = strtolower(
            $uploadedImage->guessExtension() ?? ''
        );

        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }

        $directory = $kernel->getProjectDir() . '/public/uploads/games';

        if (!is_dir($directory)) {
            return null;
        }

        $uploadedHash = hash_file('sha256', $uploadedImage->getPathname());

        if ($uploadedHash === false) {
            return null;
        }

        foreach (glob($directory . '/*') ?: [] as $file) {
            if (!is_file($file)) {
                continue;
            }

            $existingExtension = strtolower(
                pathinfo($file, PATHINFO_EXTENSION)
            );

            if (!in_array($existingExtension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                continue;
            }

            $existingHash = hash_file('sha256', $file);

            if ($existingHash !== false && hash_equals($existingHash, $uploadedHash)) {
                return basename($file);
            }
        }

        return null;
    }

    private function isExistingImage(
        string $imageName,
        KernelInterface $kernel
    ): bool {
        if ($imageName === '' || basename($imageName) !== $imageName) {
            return false;
        }

        return is_file(
            $kernel->getProjectDir()
            . '/public/uploads/games/'
            . $imageName
        );
    }
}
