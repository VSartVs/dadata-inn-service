<?php

namespace App\Service;

use App\Entity\Organization;
use App\Enum\OrganizationStatus;
use App\Repository\OrganizationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CheckInnService
{
    public function __construct(
        private DaDataService $daDataService,
        private OrganizationRepository $repo,
        private EntityManagerInterface $entityManager
    ) {}

    public function getOrganizationByInn(string $inn): ?Organization
    {
        $result = $this->daDataService->getOrganizationByInn($inn);
        if (empty($result) || empty($result['suggestions'])) {
            throw new NotFoundHttpException('Organization not found');
        }
        $organizationInfo = $result['suggestions'][0];
        $organization = $this->repo->findOneBy(['inn' => $inn]) ?? new Organization();
        $organization->setInn($inn);
        $organization->setName($organizationInfo['value']);
        $statusRaw = $organizationInfo['data']['state']['status'] ?? null;
        $status = $statusRaw
            ? OrganizationStatus::tryFrom($statusRaw)
            : OrganizationStatus::UNKNOWN;

        $organization->setStatus($status);
        $organization->setOkved($organizationInfo['data']['okved']);

        $this->entityManager->persist($organization);
        $this->entityManager->flush();

        return $organization;
    }
}
