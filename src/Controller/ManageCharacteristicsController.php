<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Characteristic;
use App\Form\Characteristic as CharacteristicForm;
use App\Generics\RoleGenerics;
use App\Helpers\FormHelper;
use App\Helpers\TemplateHelper;
use App\Helpers\UserHelper;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ManageCharacteristicsController
{
    public function __construct(
        private readonly UserHelper $user_helper,
        private readonly FormHelper $form_helper,
        private readonly TemplateHelper $template_helper,
    ) {
    }

    public function indexAction(): Response
    {
        $this->user_helper->denyAccessUnlessGranted(RoleGenerics::ROLE_ADMIN_CHARACTERISTICS);

        return $this->template_helper->render('manageCharacteristics/index.html.twig', [
            TemplateHelper::PARAMETER_PAGE_TITLE => 'Beheer karakteristieken',
            'characteristics' => $this->form_helper
                ->getDoctrine()
                ->getRepository(Characteristic::class)
                ->findBy([], ['name' => 'ASC']),
        ]);
    }

    public function editAction(Request $request, int $id): Response|RedirectResponse
    {
        $this->user_helper->denyAccessUnlessGranted(RoleGenerics::ROLE_ADMIN_CHARACTERISTICS);

        $characteristic = $this->form_helper->getDoctrine()->getRepository(Characteristic::class)->find($id);
        if (null === $characteristic) {
            $characteristic = new Characteristic();
        }
        $form = $this->form_helper->getFactory()->create(CharacteristicForm::class, $characteristic);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if (null === $characteristic->id) {
                $this->form_helper->getDoctrine()->getManager()->persist($characteristic);
                return $this->form_helper->finishFormHandling('Karakteristiek toegevoegd', 'manage_characteristics');
            }
            return $this->form_helper->finishFormHandling('Karakteristiek bijgewerkt', 'manage_characteristics');
        }

        return $this->template_helper->render('manageCharacteristics/item.html.twig', [
            TemplateHelper::PARAMETER_PAGE_TITLE => 'Beheer karakteristiek',
            'characteristic' => $characteristic,
            TemplateHelper::PARAMETER_FORM => $form->createView(),
        ]);
    }
}
