<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Help;
use App\Helpers\TemplateHelper;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Response;

final class HelpController
{
    public function __construct(
        private readonly ManagerRegistry $doctrine,
        private readonly TemplateHelper $template_helper,
    ) {
    }

    public function indexAction(int $id): Response
    {
        $item = $this->doctrine->getRepository(Help::class)->find($id);
        if (null === $item) {
            $item = $this->doctrine->getRepository(Help::class)->find(1);
        }

        return $this->template_helper->render('help/index.html.twig', [
            TemplateHelper::PARAMETER_PAGE_TITLE => 'Help',
            'allItems' => $this->doctrine->getRepository(Help::class)->findBy([], ['title' => 'ASC']),
            'item' => $item,
        ]);
    }
}
