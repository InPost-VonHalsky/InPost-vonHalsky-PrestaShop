<?php
/**
 * Base class of the module's Symfony admin controllers.
 *
 * @author    SII Poland
 * @copyright 2025 SII Poland
 * @license   Commercial
 */

declare(strict_types=1);

namespace Inpost\VonHalsky\Controller\Admin;

use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Psr\Container\ContainerInterface;
use Symfony\Component\HttpKernel\Kernel;

/**
 * Keeps the admin controllers working on PrestaShop 8 (Symfony 4.4) and 9 (Symfony 6.4).
 *
 * Every controller service gets the global container (setContainer, needed by the
 * PrestaShop 8 FrameworkBundleAdminController) and a small service locator
 * (setControllerLocator, see config/services.yml).
 *
 * On Symfony 6 the global container no longer exposes private services such as
 * "twig" or "security.csrf.token_manager", so AbstractController helpers
 * (render, isCsrfTokenValid, createForm...) fail with it. There the locator
 * becomes the controller container; the PrestaShop 9 FrameworkBundleAdminController
 * keeps the global container as a fallback for $this->get() and its own helpers.
 */
abstract class AbstractInpostAdminController extends FrameworkBundleAdminController
{
    public function setControllerLocator(ContainerInterface $locator): void
    {
        if (Kernel::MAJOR_VERSION >= 6) {
            $this->setContainer($locator);
        }
    }
}
