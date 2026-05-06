<?php

namespace App\Controller;

use App\Dto\Request\CheckInnRequest;
use App\Dto\Response\OrganizationResource;
use App\Service\CheckInnService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class OrganizationController extends AbstractController
{

    #[Route('/api/check/inn', name: 'api_check_inn', methods: ['POST'])]
    public function checkInn(
        #[MapRequestPayload] CheckInnRequest $request,
        CheckInnService                      $checkInnService
    ): JsonResponse
    {
        $organization = $checkInnService->getOrganizationByInn($request->inn);

        return $this->json([
            'success'=>true,
            'organization'=>OrganizationResource::fromEntity($organization)
        ]);
    }
}
