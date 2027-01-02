<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Transporter;
use App\Form\Transporter as TransporterForm;
use App\Generics\RoleGenerics;
use App\Helpers\FormHelper;
use App\Helpers\TemplateHelper;
use App\Helpers\UserHelper;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ManageTransportersController
{
    public function __construct(
        private readonly UserHelper $user_helper,
        private readonly FormHelper $form_helper,
        private readonly TemplateHelper $template_helper,
    ) {
    }

    public function indexAction(): Response
    {
        $this->user_helper->denyAccessUnlessGranted(RoleGenerics::ROLE_ADMIN_TRANSPORTERS);

        return $this->template_helper->render('manageTransporters/index.html.twig', [
            TemplateHelper::PARAMETER_PAGE_TITLE => 'Beheer vervoerders',
            'transporters' => $this->form_helper
                ->getDoctrine()
                ->getRepository(Transporter::class)
                ->findBy([], ['name' => 'ASC']),
        ]);
    }

    public function editAction(Request $request, int $id): Response|RedirectResponse
    {
        $this->user_helper->denyAccessUnlessGranted(RoleGenerics::ROLE_ADMIN_TRANSPORTERS);

        $transporter = $this->form_helper->getDoctrine()->getRepository(Transporter::class)->find($id);
        if (null === $transporter) {
            $transporter = new Transporter();
        }
        $form = $this->form_helper->getFactory()->create(TransporterForm::class, $transporter);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if (null === $transporter->id) {
                $this->form_helper->getDoctrine()->getManager()->persist($transporter);
                return $this->form_helper->finishFormHandling('Vervoerder toegevoegd', 'manage_transporters');
            }
            return $this->form_helper->finishFormHandling('Vervoerder bijgewerkt', 'manage_transporters');
        }

        return $this->template_helper->render('manageTransporters/item.html.twig', [
            TemplateHelper::PARAMETER_PAGE_TITLE => 'Beheer vervoerder',
            'transporter' => $transporter,
            TemplateHelper::PARAMETER_FORM => $form->createView(),
        ]);
    }
}
