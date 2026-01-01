<?php

namespace App\Controller;

use App\Repository\NotesRepository;
use App\Repository\WargameRepository;
use App\Service\WargameExportBuilder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route("/")]
    public function index(WargameRepository $wargameRepository): Response
    {
        $wargames = $wargameRepository->getWargames();
        return $this->render("main/home.html.twig", [
            "wargameCategories" => $wargames,    
        ]);
    }

    #[Route("/wargames/{id}", name: "get_wargame_page", methods: ["GET", "POST"])]
    public function getWargamePage(
        string $id,
        Request $request,
        WargameRepository $wargameRepository,
        NotesRepository $notesRepository,
    ): Response
    {
        $wargame = $wargameRepository->find($id);

        if (!$wargame) {
            throw $this->createNotFoundException("Wargame not found");
        }

        if ($request->isMethod("POST")) {
            $notesRepository->saveEntry(
                $id,
                [
                    'notes' => (string) $request->request->get("notes", ""),
                    'password' => $request->request->get("password") ?: null,
                ]
            );

            return $this->redirectToRoute("get_wargame_page", ["id" => $id]);
        }

        return $this->render("main/wargame.html.twig", [
            "wargame" => $wargame
        ]);
    }

    #[Route("/wargames/{id}/export.{format}", name: "export_wargame", requirements: ["format" => "md"], methods: ["GET"])]
    public function exportWargame(
        string $id,
        string $format,
        WargameRepository $wargameRepository,
        WargameExportBuilder $exportBuilder,
    ): Response {
        $wargame = $wargameRepository->find($id);

        if (!$wargame) {
            throw $this->createNotFoundException("Wargame not found");
        }

        $filename = sprintf("%s.%s", $id, $format);
        $headers = [
            "Content-Disposition" => sprintf('attachment; filename="%s"', $filename),
        ];

        return match ($format) {
            "md" => new Response(
                $exportBuilder->buildMarkdown($wargame),
                Response::HTTP_OK,
                array_merge($headers, ["Content-Type" => "text/markdown"])
            ),
            default => throw $this->createNotFoundException("Format not supported"),
        };
    }

    #[Route("/export.{format}", name: "export_all_wargames", requirements: ["format" => "md"], methods: ["GET"])]
    public function exportAllWargames(
        string $format,
        WargameRepository $wargameRepository,
        WargameExportBuilder $exportBuilder,
    ): Response {
        $wargames = $wargameRepository->getAllWargames();

        $filename = sprintf("wargames.%s", $format);
        $headers = [
            "Content-Disposition" => sprintf('attachment; filename="%s"', $filename),
        ];

        return match ($format) {
            "md" => new Response(
                $exportBuilder->buildMarkdownCollection($wargames),
                Response::HTTP_OK,
                array_merge($headers, ["Content-Type" => "text/markdown"])
            ),
            default => throw $this->createNotFoundException("Format not supported"),
        };
    }
}
