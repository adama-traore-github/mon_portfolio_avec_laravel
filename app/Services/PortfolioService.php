<?php

namespace App\Services;

class PortfolioService
{
    /**
     * Retourne la liste structurée des projets.
     */
    public function getProjects(): array
    {
        return config('portfolio.projects', []);
    }

    /**
     * Recherche un projet par son identifiant unique.
     */
    public function findProjectById(string $id): ?array
    {
        foreach ($this->getProjects() as $project) {
            if (($project['id'] ?? null) === $id) {
                return $project;
            }
        }

        return null;
    }

    /**
     * Retourne les expériences professionnelles.
     */
    public function getExperiences(): array
    {
        return config('portfolio.experiences', []);
    }

    /**
     * Retourne la stack technique principale.
     */
    public function getCoreStack(): array
    {
        return config('portfolio.core_stack', []);
    }

    /**
     * Retourne les catégories de compétences.
     */
    public function getSkillCategories(): array
    {
        return config('portfolio.skill_categories', []);
    }

    /**
     * Retourne les savoir-faire.
     */
    public function getKnowhows(): array
    {
        return config('portfolio.knowhows', []);
    }

    /**
     * Retourne les certifications.
     */
    public function getCertifications(): array
    {
        return config('portfolio.certifications', []);
    }

    /**
     * Retourne les informations du propriétaire du portfolio.
     */
    public function getOwner(): array
    {
        return config('portfolio.owner', []);
    }
}
