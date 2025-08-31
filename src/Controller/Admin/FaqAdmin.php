<?php

/**
 * This file is part of Waaz Sulu Faq Bundle.
 *
 * (c) Waaz <info@waaz.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace Waaz\SuluFaqBundle\Controller\Admin;

use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\PageBundle\Admin\PageAdmin;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Component\Security\Authorization\PermissionTypes;
use Sulu\Bundle\AdminBundle\Admin\View\ViewBuilderFactoryInterface;
use Sulu\Component\Webspace\Manager\WebspaceManagerInterface;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;



class FaqAdmin extends Admin
{
  public function __construct(
    private ViewBuilderFactoryInterface $viewBuilderFactory,
    private WebspaceManagerInterface $webspaceManager,
    private SecurityCheckerInterface $securityChecker
  ) {}

  public function configureViews(ViewCollection $viewCollection): void
  {
    $formToolbarActionsWithoutType = [
      new ToolbarAction('sulu_admin.save_with_publishing'),
    ];

    $routerAttributesToFormRequest = ['parentId', 'webspace'];
    $routerAttributesToFormMetdata = ['webspace'];

    $previewCondition = 'nodeType == 1';

    if ($this->hasSomeWebspacePermission()) {
      $viewCollection->add(
        $this->viewBuilderFactory
          ->createPreviewFormViewBuilder('sulu_page.page_edit_form.faq', '/faq')
          ->setResourceKey('pages')
          ->setFormKey('faq')
          ->setTabTitle('FAQ')
          ->setTabPriority(256)
          ->addToolbarActions($formToolbarActionsWithoutType)
          ->addRouterAttributesToFormRequest($routerAttributesToFormRequest)
          ->setPreviewCondition($previewCondition)
          ->setTitleVisible(true)
          ->setTabOrder(1536)
          ->setParent(PageAdmin::EDIT_FORM_VIEW)
      );
    }
  }

  private function hasSomeWebspacePermission(): bool
  {
    foreach ($this->webspaceManager->getWebspaceCollection()->getWebspaces() as $webspace) {
      $hasWebspacePermission = $this->securityChecker->hasPermission(
        PageAdmin::SECURITY_CONTEXT_PREFIX . $webspace->getKey(),
        PermissionTypes::EDIT
      );

      if ($hasWebspacePermission) {
        return true;
      }
    }

    return false;
  }
}
