<?php

namespace App\Http\Controllers;

use App\Services\PortfolioService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        protected PortfolioService $portfolioService
    ) {}

    /**
     * Affiche la page d'accueil du portfolio.
     */
    public function home(): View
    {
        return view('pages.home', [
            'projects' => $this->portfolioService->getProjects(),
            'experiences' => $this->portfolioService->getExperiences(),
            'coreStack' => $this->portfolioService->getCoreStack(),
            'skillCategories' => $this->portfolioService->getSkillCategories(),
            'knowhows' => $this->portfolioService->getKnowhows(),
            'certifications' => $this->portfolioService->getCertifications(),
            'owner' => $this->portfolioService->getOwner(),
        ]);
    }

    /**
     * Affiche l'étude de cas détaillée d'un projet.
     */
    public function showProject(string $id): View
    {
        $project = $this->portfolioService->findProjectById($id);

        if ($project === null) {
            abort(404);
        }

        $relatedProjects = array_values(array_filter(
            $this->portfolioService->getProjects(),
            static fn (array $item): bool => ($item['id'] ?? null) !== $id
        ));

        return view('pages.project', [
            'project' => $project,
            'relatedProjects' => array_slice($relatedProjects, 0, 3),
            'owner' => $this->portfolioService->getOwner(),
        ]);
    }

    /**
     * Génère le sitemap XML dynamique.
     */
    public function sitemap(): Response
    {
        $projects = $this->portfolioService->getProjects();

        return response()
            ->view('pages.sitemap', ['projects' => $projects])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
