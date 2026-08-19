<?php

namespace App\Controller;

use App\Dto\LaunchBrief;
use App\Form\LaunchBriefType;
use App\Service\FeatureCatalog;
use App\Service\LaunchPlanGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShowcaseController extends AbstractController
{
    #[Route('/', name: 'app_showcase', methods: ['GET', 'POST'])]
    public function index(Request $request, FeatureCatalog $catalog, LaunchPlanGenerator $planGenerator): Response
    {
        $brief = new LaunchBrief();
        $form = $this->createForm(LaunchBriefType::class, $brief);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $request->getSession()->set('launch_plan', [
                'projectName' => $brief->projectName,
                'launchType' => $brief->launchType,
                'goal' => $brief->goal,
                'tasks' => $planGenerator->generate($brief),
            ]);
            $this->addFlash('success', sprintf('%s is mapped and ready for its next move.', $brief->projectName));

            return $this->redirectToRoute('app_showcase');
        }

        return $this->render('showcase/index.html.twig', [
            'features' => $catalog->all(),
            'briefForm' => $form,
            'launchPlan' => $request->getSession()->get('launch_plan'),
        ]);
    }

    #[Route('/api/features', name: 'app_features_api', methods: ['GET'])]
    public function features(FeatureCatalog $catalog): JsonResponse
    {
        return $this->json([
            'application' => 'Launchboard',
            'generated_at' => (new \DateTimeImmutable())->format(DATE_ATOM),
            'features' => $catalog->all(),
        ]);
    }
}
