<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Controller\Dashboard;

use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;
use JsonException;
use Nowo\DashboardMenuBundle\Concurrency\DashboardMenuConflictAnswer;
use Nowo\DashboardMenuBundle\Concurrency\DashboardMenuTransaction;
use Nowo\DashboardMenuBundle\Concurrency\EditVersion;
use Nowo\DashboardMenuBundle\Concurrency\StaleEditException;
use Nowo\DashboardMenuBundle\Entity\Menu;
use Nowo\DashboardMenuBundle\Entity\MenuItem;
use Nowo\DashboardMenuBundle\Form\CopyMenuType;
use Nowo\DashboardMenuBundle\Form\DashboardActionType;
use Nowo\DashboardMenuBundle\Form\ImportMenuType;
use Nowo\DashboardMenuBundle\Form\MenuItemType;
use Nowo\DashboardMenuBundle\Form\MenuType;
use Nowo\DashboardMenuBundle\Form\SearchQueryType;
use Nowo\DashboardMenuBundle\Form\SortableTreeType;
use Nowo\DashboardMenuBundle\NowoDashboardMenuBundle;
use Nowo\DashboardMenuBundle\Repository\MenuItemRepository;
use Nowo\DashboardMenuBundle\Repository\MenuRepository;
use Nowo\DashboardMenuBundle\Service\DashboardUiConfig;
use Nowo\DashboardMenuBundle\Service\ImportExportRateLimiter;
use Nowo\DashboardMenuBundle\Service\MenuExporter;
use Nowo\DashboardMenuBundle\Service\MenuImporter;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface;
use Nowo\DashboardMenuBundle\View\DashboardPages;
use Nowo\DashboardMenuBundle\View\DashboardWebUi;
use Nowo\UiKitBundle\Dialog\RemoteDialog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

use function array_is_list;
use function count;
use function in_array;
use function is_array;
use function is_bool;
use function is_int;
use function is_string;
use function json_encode;
use function strlen;
use function trigger_deprecation;

use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;
use const JSON_UNESCAPED_UNICODE;
use const SORT_NATURAL;

/**
 * Dashboard to manage menus and menu items.
 * Enable in config: nowo_dashboard_menu.dashboard.enabled: true
 * Import routes with prefix (e.g. /admin/menus): @NowoDashboardMenuBundle/Resources/config/routes_dashboard.yaml.
 *
 * @author Héctor Franco Aceituno <hectorfranco@nowo.tech>
 * @copyright 2026 Nowo.tech
 */
#[Route(path: '', name: 'nowo_dashboard_menu_dashboard_')]
final class MenuDashboardController extends AbstractController
{
    use DashboardControllerTrait;

    /**
     * Prefer {@see DashboardRoutes} in new code; these remain for backward compatibility with
     * `MenuDashboardController::ROUTE_*` references outside the bundle.
     */
    public const ROUTE_INDEX                     = DashboardRoutes::ROUTE_INDEX;
    public const ROUTE_SHOW                      = DashboardRoutes::ROUTE_SHOW;
    public const ROUTE_SHOW_ITEMS_REORDER        = DashboardRoutes::ROUTE_SHOW_ITEMS_REORDER;
    public const ROUTE_MENU_NEW                  = DashboardRoutes::ROUTE_MENU_NEW;
    public const ROUTE_MENU_EDIT                 = DashboardRoutes::ROUTE_MENU_EDIT;
    public const ROUTE_MENU_DELETE               = DashboardRoutes::ROUTE_MENU_DELETE;
    public const ROUTE_MENU_COPY                 = DashboardRoutes::ROUTE_MENU_COPY;
    public const ROUTE_ITEM_NEW                  = DashboardRoutes::ROUTE_ITEM_NEW;
    public const ROUTE_ITEM_EDIT                 = DashboardRoutes::ROUTE_ITEM_EDIT;
    public const ROUTE_ITEM_DELETE               = DashboardRoutes::ROUTE_ITEM_DELETE;
    public const ROUTE_ITEM_MOVE_UP              = DashboardRoutes::ROUTE_ITEM_MOVE_UP;
    public const ROUTE_ITEM_MOVE_DOWN            = DashboardRoutes::ROUTE_ITEM_MOVE_DOWN;
    public const ROUTE_ITEMS_REINDEX_POSITIONS   = DashboardRoutes::ROUTE_ITEMS_REINDEX_POSITIONS;
    public const ROUTE_ITEMS_CHECK_PARENT_CYCLES = DashboardRoutes::ROUTE_ITEMS_CHECK_PARENT_CYCLES;
    public const ROUTE_ITEMS_REORDER_TREE        = DashboardRoutes::ROUTE_ITEMS_REORDER_TREE;
    public const ROUTE_EXPORT_MENU               = DashboardRoutes::ROUTE_EXPORT_MENU;
    public const ROUTE_EXPORT_ALL                = DashboardRoutes::ROUTE_EXPORT_ALL;
    public const ROUTE_IMPORT                    = DashboardRoutes::ROUTE_IMPORT;

    /**
     * @return array<string, string>
     */
    private function getDashboardRoutes(): array
    {
        return DashboardRoutes::all();
    }

    /**
     * @param list<string> $routeNameExcludePatterns Regex patterns to exclude route names from the selector
     * @param list<string> $locales Enabled locales for item labels configured in the bundle
     * @param array<string, string> $modalSizes Modal size per type: menu_form, copy, item_form, delete (values: normal, lg, xl)
     * @param string|null $iconSelectorScriptUrl Optional URL of the icon-selector script (Stimulus/UX) for the item form modal
     * @param string|null $stimulusScriptUrl Optional URL of the script that loads Stimulus + Live controller (sets window.Stimulus). When null and Live is enabled, the bundle uses its own asset.
     * @param int $importMaxBytes Maximum allowed size in bytes for JSON import uploads (default 2 MiB)
     * @param int $positionStep Gap for dashboard "re-index positions" action (e.g. 100 → 100, 200, 300 per sibling group)
     * @param ImportExportRateLimiter $importExportRateLimiter Rate limiter for import/export (no-op when disabled in config)
     * @param bool $itemFormLiveComponentEnabled Whether the item form modal uses the Live Component (true when symfony/ux-live-component is installed)
     * @param DashboardUiConfig $dashboardUi Deprecated 1.x chrome hooks (dashboard.ui), read by the page factory
     * @param DashboardWebUi|null $webUi Page templates and layout (web_ui.*); null = built from the Twig service
     * @param DashboardPages|null $pages UiKit view-model factory; null = built from the router
     * @param DashboardMenuTransaction|null $transaction the write unit of every action (2.23); null = one on $entityManager
     * @param DashboardMenuConflictAnswer|null $conflictAnswer the 409 answer of a lock conflict (2.23); null = 409, Retry-After 1
     * @param DashboardMenuConfigProviderInterface|null $settings 2.32 (REQ-RUNTIME-004): asked on every request for a page size override; null = dashboard.pagination.per_page only
     */
    public function __construct(
        private readonly MenuRepository $menuRepository,
        private readonly MenuItemRepository $menuItemRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly RouterInterface $router,
        private readonly TranslatorInterface $translator,
        private readonly MenuExporter $menuExporter,
        private readonly MenuImporter $menuImporter,
        private readonly array $routeNameExcludePatterns,
        private readonly array $locales,
        private readonly bool $paginationEnabled,
        private readonly int $paginationPerPage,
        private readonly array $modalSizes,
        private readonly ?string $iconSelectorScriptUrl,
        private readonly ?string $stimulusScriptUrl,
        private readonly int $importMaxBytes,
        private readonly int $positionStep,
        private readonly ImportExportRateLimiter $importExportRateLimiter,
        private readonly bool $itemFormLiveComponentEnabled = false,
        private readonly DashboardUiConfig $dashboardUi = new DashboardUiConfig(),
        private readonly ?DashboardWebUi $webUi = null,
        private readonly ?DashboardPages $pages = null,
        private readonly ?DashboardMenuTransaction $transaction = null,
        private readonly ?DashboardMenuConflictAnswer $conflictAnswer = null,
        private readonly ?DashboardMenuConfigProviderInterface $settings = null,
    ) {
    }

    /**
     * Runs one write unit of a dashboard action (2.23, REQ-RUNTIME-003 rules 1 and 6): one transaction, flushed
     * before the commit; a lock conflict leaves as the 409 `CONFLICT_001` / `CONFLICT_002` answer.
     *
     * @template T
     *
     * @param callable(EntityManagerInterface): T $operation
     *
     * @return T
     */
    private function write(Request $request, callable $operation): mixed
    {
        $transaction = $this->transaction ?? new DashboardMenuTransaction($this->entityManager);

        return $this->conflicts()->guard($request, static fn (): mixed => $transaction->run($operation));
    }

    private function conflicts(): DashboardMenuConflictAnswer
    {
        return $this->conflictAnswer ?? new DashboardMenuConflictAnswer();
    }

    /**
     * Takes the menu row lock inside a write unit (2.23): every item-tree write serialises on it.
     */
    private function lockMenu(Menu $menu): void
    {
        if (!$this->menuRepository->lockForWrite($menu)) {
            throw $this->createNotFoundException('Menu not found.');
        }
    }

    private function webUi(): DashboardWebUi
    {
        if ($this->webUi instanceof DashboardWebUi) {
            return $this->webUi;
        }

        // The service definition always injects DashboardWebUi; this fallback (manual construction) skips the
        // legacy-layout probe instead of pulling Twig from the service container (REQ-SF-003).
        return new DashboardWebUi(null);
    }

    private function pages(): DashboardPages
    {
        return $this->pages ?? new DashboardPages($this->router, $this->dashboardUi, $this->modalSizes);
    }

    /**
     * Renders a dashboard page (UiKit scaffold) or a dialog fragment with the shared page context (script URLs, the
     * 1.x layout the bridge extends).
     *
     * @param array<string, mixed> $context
     * @param FormInterface<mixed>|null $form submitted and invalid = HTTP 422 (as AbstractController::render() does for forms)
     */
    private function renderPage(string $page, array $context, ?FormInterface $form = null): Response
    {
        $response = $form instanceof FormInterface && $form->isSubmitted() && !$form->isValid() ? new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY) : null;

        // The same URL answers the dialog fragment (X-Nowo-Dialog: 1) and the full page: caches must keep them apart.
        return RemoteDialog::vary($this->render($this->webUi()->template($page), $context + [
            'dashboard_routes'         => $this->getDashboardRoutes(),
            'icon_selector_script_url' => $this->iconSelectorScriptUrl,
            'stimulus_script_url'      => $this->stimulusScriptUrl,
        ] + $this->webUi()->context(), $response));
    }

    /**
     * True when the dashboard script loads the form into a dialog: render the fragment only. The request carries the
     * UiKit remote dialog header ({@code X-Nowo-Dialog: 1}, {@see RemoteDialog::REQUEST_HEADER}); the 2.x
     * {@code ?_modal=1} query parameter is a deprecated alias (removed in 3.0). Not a security signal: CSRF, access
     * checks and validation apply to the fragment and the page alike.
     */
    private function isDialogRequest(Request $request): bool
    {
        if (!$request->isMethod('GET')) {
            return false;
        }
        if (RemoteDialog::isRequest($request)) {
            return true;
        }
        if ($request->query->has('_modal')) {
            trigger_deprecation('nowo-tech/dashboard-menu-bundle', '2.30', 'Loading a dashboard dialog fragment with the "?_modal=1" query parameter is deprecated, send the "%s: 1" request header instead (UiKit remote dialog protocol).', RemoteDialog::REQUEST_HEADER);

            return true;
        }

        return false;
    }

    /**
     * Section focus posted with a menu / item form: the form's `_section` child, or a top-level `_section` field
     * (templates overridden before 2.12 still post it).
     *
     * @param list<string> $allowed
     */
    private function postedSection(Request $request, string $formName, array $allowed): ?string
    {
        $formData = $request->request->all()[$formName] ?? null;
        $section  = is_array($formData) ? ($formData[MenuType::SECTION_FIELD] ?? null) : null;
        $section ??= $request->request->get(MenuType::SECTION_FIELD);

        return in_array($section, $allowed, true) ? $section : null;
    }

    #[Route(path: '', name: 'index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $searchForm = $this->createForm(SearchQueryType::class, [
            'q' => (string) $request->query->get('q', ''),
        ], [
            'action' => $this->generateUrl(DashboardRoutes::ROUTE_INDEX),
        ]);
        $searchForm->handleRequest($request);

        $search = trim((string) (($searchForm->getData()['q'] ?? '') ?: ''));
        $page   = max(1, (int) $request->query->get('page', 1));

        if ($this->paginationEnabled) {
            $perPage    = $this->settings?->current()->perPage ?? $this->paginationPerPage;
            $total      = $this->menuRepository->countForDashboard($search);
            $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
            $page       = max(1, min($page, $totalPages > 0 ? $totalPages : 1));
            $offset     = ($page - 1) * $perPage;
            $menus      = $this->menuRepository->findForDashboard($search, $offset, $perPage);
            $pagination = $this->pages()->pagination($page, $perPage, $total, $totalPages);
        } else {
            $menus      = $this->menuRepository->findForDashboard($search, 0);
            $pagination = null;
        }

        $menuIds = [];
        foreach ($menus as $menu) {
            if ($menu->getId() !== null) {
                $menuIds[] = (int) $menu->getId();
            }
        }
        $menuItemCounts = $this->menuItemRepository->countForMenus($menuIds);

        $deleteForms = [];
        foreach ($menus as $menu) {
            $menuId = $menu->getId();
            if ($menuId === null || $menu->isBase()) {
                continue;
            }
            $deleteForms[(int) $menuId] = $this->createActionForm(
                $this->generateUrl(DashboardRoutes::ROUTE_MENU_DELETE, ['id' => $menuId]),
                'delete_menu_' . $menuId,
            )->createView();
        }

        return $this->renderPage('index', [
            'page'    => $this->pages()->indexPage($menus, $menuItemCounts, $searchForm->createView(), $search, $pagination, $deleteForms, $this->webUi()->layout()),
            'dialogs' => $this->pages()->dialogs([DashboardPages::DIALOG_MENU, DashboardPages::DIALOG_COPY, DashboardPages::DIALOG_IMPORT]),
        ]);
    }

    #[Route(path: '/menu/new', name: 'menu_new', methods: ['GET', 'POST'])]
    public function newMenu(Request $request): Response
    {
        $menu = new Menu();
        /** @var FormInterface<Menu|null> $form */
        $form = $this->createForm(MenuType::class, $menu, [
            'action'  => $this->generateUrl(DashboardRoutes::ROUTE_MENU_NEW),
            'section' => 'basic',
        ]);
        $form->handleRequest($request);
        $menu = $form->getData() ?? $menu;
        if ($form->isSubmitted() && $form->isValid()) {
            if ($menu->getCode() !== '') {
                $existing = $this->menuRepository->findOneByCodeAndContext($menu->getCode(), $menu->getContext());
                if ($existing instanceof Menu) {
                    $form->addError(new FormError($this->translator->trans('dashboard.unique_code_context_error', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN)));
                } else {
                    try {
                        $this->write($request, static function (EntityManagerInterface $em) use ($menu): void {
                            $em->persist($menu);
                        });
                    } catch (UniqueConstraintViolationException) {
                        // A concurrent request created the same code + context after the check: same answer as the check.
                        $form->addError(new FormError($this->translator->trans('dashboard.unique_code_context_error', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN)));

                        return $this->renderMenuForm($request, $form, false, null, null);
                    }
                    $this->addFlash('success', 'Menu created.');

                    return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_INDEX, []);
                }
            } else {
                $this->addFlash('error', 'Code is required.');
            }
        }

        return $this->renderMenuForm($request, $form, false, null, null);
    }

    /**
     * @param FormInterface<Menu>|FormInterface<Menu|null> $form
     */
    private function renderMenuForm(Request $request, FormInterface $form, bool $isEdit, ?Menu $menu, ?string $section): Response
    {
        $context = ['form' => $form->createView(), 'is_edit' => $isEdit, 'section_focus' => $section, 'menu' => $menu];
        if ($this->isDialogRequest($request)) {
            return $this->renderPage('menu_form_partial', $context, $form);
        }

        return $this->renderPage('menu_form', $context + [
            'page' => $this->pages()->menuFormPage($context['form'], $isEdit, $menu, $section, $this->webUi()->layout()),
        ], $form);
    }

    #[Route(path: '/{id}/items/reorder', name: 'show_items_reorder', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showItemsReorder(int $id): Response
    {
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $itemsRaw    = $this->menuItemRepository->findAllForMenuOrderedByTree($menu, 'en');
        $itemsTree   = $this->buildMenuItemTreeForSortable($itemsRaw);
        $reorderForm = $this->createForm(SortableTreeType::class, null, [
            'action'        => $this->generateUrl(DashboardRoutes::ROUTE_ITEMS_REORDER_TREE, ['id' => $id]),
            'csrf_token_id' => 'reorder_tree_' . $id,
        ]);

        return $this->renderPage('show_items_reorder', [
            'header'       => $this->pages()->reorderHeader($menu),
            'layout'       => $this->webUi()->layout(),
            'bundle'       => DashboardPages::BUNDLE,
            'menu'         => $menu,
            'items_tree'   => $itemsTree,
            'reorder_form' => $reorderForm->createView(),
            'dialogs'      => $this->pages()->dialogs([DashboardPages::DIALOG_MENU, DashboardPages::DIALOG_COPY, DashboardPages::DIALOG_ITEM]),
        ]);
    }

    #[Route(path: '/{id}', name: 'show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, Request $request): Response
    {
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $items            = $this->menuItemRepository->findAllForMenuOrderedByTree($menu, 'en');
        $items            = $this->orderItemsByTreeForDisplay($items);
        $siblings         = $this->computeSiblingMaps($items);
        $itemDepths       = $this->computeItemDepths($items);
        $itemParentLabels = $this->computeParentLabels($items, 'en');

        $reindexPositionsForm = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_ITEMS_REINDEX_POSITIONS, ['id' => $id]),
            'reindex_positions_' . $id,
        );
        $checkParentCyclesForm = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_ITEMS_CHECK_PARENT_CYCLES, ['id' => $id]),
            'check_parent_cycles_' . $id,
        );
        $itemMoveUpForms   = [];
        $itemMoveDownForms = [];
        $itemDeleteForms   = [];
        foreach ($items as $item) {
            $itemId = $item->getId();
            if ($itemId === null) {
                continue;
            }
            if (($siblings['prev'][(int) $itemId] ?? null) !== null) {
                $itemMoveUpForms[(int) $itemId] = $this->createActionForm(
                    $this->generateUrl(DashboardRoutes::ROUTE_ITEM_MOVE_UP, ['id' => $id, 'itemId' => $itemId]),
                    'item_move_up_' . $itemId,
                )->createView();
            }
            if (($siblings['next'][(int) $itemId] ?? null) !== null) {
                $itemMoveDownForms[(int) $itemId] = $this->createActionForm(
                    $this->generateUrl(DashboardRoutes::ROUTE_ITEM_MOVE_DOWN, ['id' => $id, 'itemId' => $itemId]),
                    'item_move_down_' . $itemId,
                )->createView();
            }
            $itemDeleteForms[(int) $itemId] = $this->createActionForm(
                $this->generateUrl(DashboardRoutes::ROUTE_ITEM_DELETE, ['id' => $id, 'itemId' => $itemId]),
                'delete_item_' . $itemId,
            )->createView();
        }
        $locale = $request->getLocale();

        return $this->renderPage('show', [
            'page'           => $this->pages()->showPage($menu, $items !== [], $reindexPositionsForm->createView(), $checkParentCyclesForm->createView(), $this->positionStep, $this->webUi()->layout()),
            'menu'           => $menu,
            'item_columns'   => $this->pages()->itemColumns($locale),
            'item_rows'      => $this->pages()->itemRows($menu, $items, $itemDepths, $itemParentLabels, $itemMoveUpForms, $itemMoveDownForms, $itemDeleteForms, $locale),
            'add_item'       => $this->pages()->addItemAction($menu),
            'current_locale' => $locale,
            'dialogs'        => $this->pages()->dialogs([DashboardPages::DIALOG_MENU, DashboardPages::DIALOG_COPY, DashboardPages::DIALOG_ITEM]),
        ]);
    }

    #[Route(path: '/{id}/items/reindex-positions', name: 'items_reindex_positions', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function itemsReindexPositions(Request $request, int $id): RedirectResponse
    {
        $form = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_ITEMS_REINDEX_POSITIONS, ['id' => $id]),
            'reindex_positions_' . $id,
        );
        $form->handleRequest($request);
        $this->assertSubmittedValidActionForm($form);
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $changed = $this->write($request, function () use ($menu): int {
            $this->lockMenu($menu);

            return $this->menuItemRepository->reindexPositionsWithStep($menu, $this->positionStep);
        });
        if ($changed > 0) {
            $this->addFlash(
                'success',
                $this->translator->trans('dashboard.reindex_positions_done', ['%step%' => (string) $this->positionStep], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
            );
        } else {
            $this->addFlash(
                'info',
                $this->translator->trans('dashboard.reindex_positions_unchanged', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
            );
        }

        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
    }

    #[Route(path: '/{id}/items/check-parent-cycles', name: 'items_check_parent_cycles', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function itemsCheckParentCycles(Request $request, int $id): RedirectResponse
    {
        $form = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_ITEMS_CHECK_PARENT_CYCLES, ['id' => $id]),
            'check_parent_cycles_' . $id,
        );
        $form->handleRequest($request);
        $this->assertSubmittedValidActionForm($form);
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $cycle = $this->menuItemRepository->findFirstParentIdCycleChain($menu);
        if ($cycle === null) {
            $this->addFlash(
                'success',
                $this->translator->trans('dashboard.check_parent_cycles_ok', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
            );
        } else {
            $chain = implode(' → ', array_map(static fn (int $i): string => (string) $i, $cycle));
            if ($cycle !== []) {
                $chain .= ' → ' . $cycle[0];
            }
            $this->addFlash(
                'error',
                $this->translator->trans('dashboard.check_parent_cycles_loop', ['%chain%' => $chain], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
            );
        }

        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
    }

    #[Route(path: '/{id}/items/reorder-tree', name: 'items_reorder_tree', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function itemsReorderTree(Request $request, int $id): RedirectResponse
    {
        $form = $this->createForm(SortableTreeType::class, null, [
            'action'        => $this->generateUrl(DashboardRoutes::ROUTE_ITEMS_REORDER_TREE, ['id' => $id]),
            'csrf_token_id' => 'reorder_tree_' . $id,
        ]);
        $form->handleRequest($request);
        $this->assertSubmittedValidActionForm($form);
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $data = $form->getData();
        $raw  = is_array($data) ? (string) ($data['tree'] ?? '') : '';
        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $this->addFlash(
                'error',
                $this->translator->trans('dashboard.reorder_tree_invalid_json', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
            );

            return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        if (!is_array($decoded) || !array_is_list($decoded)) {
            $this->addFlash(
                'error',
                $this->translator->trans('dashboard.reorder_tree_invalid_payload', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
            );

            return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        /** @var list<array{id: int, parent_id: int|null, position: int}> $nodes */
        $nodes = [];
        foreach ($decoded as $row) {
            if (!is_array($row)) {
                $this->addFlash(
                    'error',
                    $this->translator->trans('dashboard.reorder_tree_invalid_payload', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
                );

                return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
            }
            $itemId = isset($row['id']) ? (int) $row['id'] : 0;
            if ($itemId <= 0) {
                $this->addFlash(
                    'error',
                    $this->translator->trans('dashboard.reorder_tree_invalid_payload', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
                );

                return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
            }
            $parentRaw = $row['parent_id'] ?? null;
            $parentId  = null;
            if ($parentRaw !== null && $parentRaw !== '') {
                $parentId = (int) $parentRaw;
            }
            $position = isset($row['position']) ? (int) $row['position'] : 0;
            $nodes[]  = ['id' => $itemId, 'parent_id' => $parentId, 'position' => $position];
        }
        try {
            $this->write($request, function () use ($menu, $nodes): void {
                $this->lockMenu($menu);
                $this->menuItemRepository->applyTreeLayout($menu, $nodes, $this->positionStep);
            });
        } catch (InvalidArgumentException $e) {
            $flashKey = $e->getMessage() === MenuItemRepository::TREE_LAYOUT_SECTION_MUST_BE_ROOT
                ? 'dashboard.reorder_tree_section_not_root'
                : 'dashboard.reorder_tree_invalid_layout';
            $this->addFlash(
                'error',
                $this->translator->trans($flashKey, [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
            );

            return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        $this->addFlash(
            'success',
            $this->translator->trans('dashboard.reorder_tree_done', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN),
        );

        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
    }

    /**
     * @param list<MenuItem> $items Items for one menu (any order)
     *
     * @return list<array{item: MenuItem, children: list<array<string, mixed>>}>
     */
    private function buildMenuItemTreeForSortable(array $items): array
    {
        /** @var array<string, list<MenuItem>> $byParent */
        $byParent = [];
        foreach ($items as $item) {
            $parentId = $item->getParent()?->getId();
            $key      = $parentId !== null ? (string) $parentId : '__root';
            $byParent[$key] ??= [];
            $byParent[$key][] = $item;
        }

        foreach ($byParent as &$siblings) {
            usort($siblings, static function (MenuItem $a, MenuItem $b): int {
                $diff = $a->getPosition() <=> $b->getPosition();
                if ($diff !== 0) {
                    return $diff;
                }

                return ($a->getId() ?? 0) <=> ($b->getId() ?? 0);
            });
        }
        unset($siblings);

        $build = static function (string $parentKey) use (&$build, $byParent): array {
            $out = [];
            foreach ($byParent[$parentKey] ?? [] as $item) {
                $itemId   = $item->getId();
                $children = $itemId !== null ? $build((string) $itemId) : [];

                $out[] = [
                    'item'     => $item,
                    'children' => $children,
                ];
            }

            return $out;
        };

        return $build('__root');
    }

    /**
     * @param list<MenuItem> $items Flat list ordered by parent then position
     *
     * @return array<int, int> Map item id => depth (0 = root, 1 = first level, etc.)
     */
    private function computeItemDepths(array $items): array
    {
        $depths = [];
        foreach ($items as $item) {
            $id = $item->getId();
            if ($id === null) {
                continue;
            }
            $depth = 0;
            $p     = $item->getParent();
            while ($p !== null) {
                ++$depth;
                $p = $p->getParent();
            }
            $depths[$id] = $depth;
        }

        return $depths;
    }

    /**
     * @param list<MenuItem> $items Flat list ordered by parent then position
     *
     * @return array{prev: array<int|string, int|null>, next: array<int|string, int|null>}
     */
    private function computeSiblingMaps(array $items): array
    {
        $byParent = [];
        foreach ($items as $item) {
            $pid = $item->getParent()?->getId() ?? -1;
            $byParent[$pid] ??= [];
            $byParent[$pid][] = $item;
        }
        $prev = [];
        $next = [];
        foreach ($byParent as $group) {
            foreach ($group as $i => $item) {
                // An unsaved item (null id) keys '' as before; PHP 8.6 deprecates null as an array offset.
                $id        = $item->getId() ?? '';
                $prev[$id] = $i > 0 ? $group[$i - 1]->getId() : null;
                $next[$id] = $i < count($group) - 1 ? $group[$i + 1]->getId() : null;
            }
        }

        return ['prev' => $prev, 'next' => $next];
    }

    /**
     * @param list<MenuItem> $items
     *
     * @return list<MenuItem>
     */
    private function orderItemsByTreeForDisplay(array $items): array
    {
        /** @var array<string, list<MenuItem>> $byParent */
        $byParent = [];
        foreach ($items as $item) {
            $parentId = $item->getParent()?->getId();
            $key      = $parentId !== null ? (string) $parentId : '__root';
            $byParent[$key] ??= [];
            $byParent[$key][] = $item;
        }

        foreach ($byParent as &$siblings) {
            usort($siblings, static function (MenuItem $a, MenuItem $b): int {
                $diff = $a->getPosition() <=> $b->getPosition();
                if ($diff !== 0) {
                    return $diff;
                }

                return ($a->getId() ?? 0) <=> ($b->getId() ?? 0);
            });
        }
        unset($siblings);

        $ordered = [];
        $walk    = static function (string $parentKey) use (&$walk, &$ordered, $byParent): void {
            foreach ($byParent[$parentKey] ?? [] as $item) {
                $ordered[] = $item;
                $itemId    = $item->getId();
                if ($itemId !== null) {
                    $walk((string) $itemId);
                }
            }
        };
        $walk('__root');

        return $ordered;
    }

    /**
     * @param list<MenuItem> $items Flat list ordered by parent then position
     *
     * @return array<int, string> Map item id => parent label (or the translated root label, e.g. "— Root —", for root)
     */
    private function computeParentLabels(array $items, string $locale = 'en'): array
    {
        $labels = [];
        foreach ($items as $item) {
            $id = $item->getId();
            if ($id === null) {
                continue;
            }
            $parent      = $item->getParent();
            $labels[$id] = $parent?->getLabelForLocale($locale) ?? $this->translator->trans('dashboard.root', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN);
        }

        return $labels;
    }

    #[Route(path: '/{id}/item/{itemId}/move-up', name: 'item_move_up', requirements: ['id' => '\d+', 'itemId' => '\d+'], methods: ['POST'])]
    public function itemMoveUp(Request $request, int $id, int $itemId): RedirectResponse
    {
        $form = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_ITEM_MOVE_UP, ['id' => $id, 'itemId' => $itemId]),
            'item_move_up_' . $itemId,
        );
        $form->handleRequest($request);
        $this->assertSubmittedValidActionForm($form);
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $item = $this->menuItemRepository->find($itemId);
        if ($item === null || $item->getMenu() !== $menu) {
            $this->addFlash('error', 'Item not found.');

            return $this->redirectToRoute(DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        if (!$this->write($request, fn (EntityManagerInterface $em): bool => $this->swapWithSibling($em, $menu, $item, -1))) {
            $this->addFlash('info', 'Item is already first among its siblings.');

            return $this->redirectToRoute(DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        $this->addFlash('success', 'Item moved up.');

        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id], 'item-' . $itemId);
    }

    #[Route(path: '/{id}/item/{itemId}/move-down', name: 'item_move_down', requirements: ['id' => '\d+', 'itemId' => '\d+'], methods: ['POST'])]
    public function itemMoveDown(Request $request, int $id, int $itemId): RedirectResponse
    {
        $form = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_ITEM_MOVE_DOWN, ['id' => $id, 'itemId' => $itemId]),
            'item_move_down_' . $itemId,
        );
        $form->handleRequest($request);
        $this->assertSubmittedValidActionForm($form);
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $item = $this->menuItemRepository->find($itemId);
        if ($item === null || $item->getMenu() !== $menu) {
            $this->addFlash('error', 'Item not found.');

            return $this->redirectToRoute(DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        if (!$this->write($request, fn (EntityManagerInterface $em): bool => $this->swapWithSibling($em, $menu, $item, 1))) {
            $this->addFlash('info', 'Item is already last among its siblings.');

            return $this->redirectToRoute(DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        $this->addFlash('success', 'Item moved down.');

        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id], 'item-' . $itemId);
    }

    /**
     * Swaps the item's position with its previous ($direction -1) or next (+1) sibling, under the menu lock and on
     * positions read after it (2.23): two concurrent moves of one sibling group run one after the other.
     *
     * @return bool false when there is no sibling in that direction
     */
    private function swapWithSibling(EntityManagerInterface $em, Menu $menu, MenuItem $item, int $direction): bool
    {
        $this->lockMenu($menu);
        // The item was read before the lock: take the committed position and parent.
        $em->refresh($item);
        $siblings = $this->menuItemRepository->findSiblingsByPosition($item);
        $idx      = null;
        foreach ($siblings as $i => $sibling) {
            if ($sibling->getId() === $item->getId()) {
                $idx = $i;
                break;
            }
        }
        $other = $idx === null ? null : ($siblings[$idx + $direction] ?? null);
        if (!$other instanceof MenuItem) {
            return false;
        }

        $itemPos = $item->getPosition();
        $item->setPosition($other->getPosition());
        $other->setPosition($itemPos);

        return true;
    }

    #[Route(path: '/{id}/edit', name: 'menu_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function editMenu(Request $request, int $id): Response
    {
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $sectionFocus = in_array($request->query->get('section'), ['basic', 'config'], true) ? $request->query->get('section') : null;
        if ($sectionFocus === null && $request->isMethod('POST')) {
            $sectionFocus = $this->postedSection($request, 'menu', ['basic', 'config']);
        }
        $wasBase      = $menu->isBase();
        $menuSnapshot = $this->snapshotMenuForBaseProtection($menu);
        $originalCode = $menu->getCode();
        $form         = $this->createForm(MenuType::class, $menu, [
            'action'  => $this->generateUrl(DashboardRoutes::ROUTE_MENU_EDIT, ['id' => $id]),
            'section' => $sectionFocus,
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if ($wasBase) {
                // Base menus are immutable: the only allowed edit is unchecking "base".
                $unsetBase = !$menu->isBase();
                $this->restoreMenuFromSnapshot($menu, $menuSnapshot);
                $menu->setBase(!$unsetBase);
            }
            if ($menu->isBase()) {
                $menu->setCode($originalCode);
            }
            $existing = $this->menuRepository->findOneByCodeAndContext($menu->getCode(), $menu->getContext());
            if ($existing instanceof Menu && $existing->getId() !== $menu->getId()) {
                $form->addError(new FormError($this->translator->trans('dashboard.unique_code_context_error', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN)));
            } else {
                $baseVersion = $form->has(MenuType::BASE_VERSION_FIELD) ? EditVersion::posted($form->get(MenuType::BASE_VERSION_FIELD)->getData()) : null;
                // Bumped with the form's changes, before the unit computes the change sets (2.24).
                $menu->bumpEditVersion();
                try {
                    // The form bound into the managed menu: the unit flushes it, after the menu lock and the version
                    // check (2.24, REQ-RUNTIME-003 rule 4: an admin who saved meanwhile wins; the stale answer drops
                    // the entity, so the bump is never stored).
                    $this->write($request, function () use ($menu, $baseVersion): void {
                        $this->lockMenu($menu);
                        EditVersion::assertCurrent($this->menuRepository->storedEditVersion((int) $menu->getId()), $baseVersion);
                    });
                } catch (StaleEditException) {
                    return $this->staleEditAnswer($menu, $id, 'This menu was changed by someone else while you were editing it. Reload it and apply your change again.');
                } catch (UniqueConstraintViolationException) {
                    $form->addError(new FormError($this->translator->trans('dashboard.unique_code_context_error', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN)));

                    return $this->renderMenuForm($request, $form, true, $menu, is_string($sectionFocus) ? $sectionFocus : null);
                }
                $this->addFlash('success', 'Menu updated.');

                return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
            }
        }

        return $this->renderMenuForm($request, $form, true, $menu, is_string($sectionFocus) ? $sectionFocus : null);
    }

    /**
     * The domain answer of a stale edit (2.24, REQ-RUNTIME-003 rule 4): the unsaved form values are dropped from the
     * manager (a later flush must not store them), the admin is told, and the menu page shows the stored state. No
     * conflict code: nothing is locked or failed, the form was built from an older version.
     */
    private function staleEditAnswer(Menu|MenuItem $entity, int $menuId, string $message): RedirectResponse
    {
        if ($this->entityManager->contains($entity)) {
            $this->entityManager->detach($entity);
        }
        $this->addFlash('error', $message);

        return $this->redirectToRoute(DashboardRoutes::ROUTE_SHOW, ['id' => $menuId]);
    }

    #[Route(path: '/{id}/delete', name: 'menu_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function deleteMenu(Request $request, int $id): RedirectResponse
    {
        $form = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_MENU_DELETE, ['id' => $id]),
            'delete_menu_' . $id,
        );
        $form->handleRequest($request);
        $this->assertSubmittedValidActionForm($form);
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        if ($menu->isBase()) {
            $this->addFlash('error', 'Base menus cannot be deleted.');

            return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_INDEX, []);
        }
        $this->write($request, function (EntityManagerInterface $em) use ($menu): void {
            $this->lockMenu($menu);
            $em->remove($menu);
        });
        $this->addFlash('success', 'Menu deleted.');

        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_INDEX, []);
    }

    #[Route(path: '/export', name: 'export_all', methods: ['GET'])]
    public function exportAll(Request $request): StreamedResponse
    {
        $this->importExportRateLimiter->consume($this->getRateLimitKey($request));
        $data = $this->menuExporter->exportAll();
        $json = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $response = new StreamedResponse(static function () use ($json): void {
            echo $json;
        });
        $response->headers->set('Content-Type', 'application/json');
        $response->headers->set('Content-Disposition', 'attachment; filename="dashboard-menus-export.json"');

        return $response;
    }

    #[Route(path: '/{id}/export', name: 'export_menu', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function exportMenu(Request $request, int $id): StreamedResponse|Response
    {
        $this->importExportRateLimiter->consume($this->getRateLimitKey($request));
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $data = $this->menuExporter->exportMenu($menu);
        $json = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $safeCode = preg_replace('/[^a-zA-Z0-9_-]/', '_', $menu->getCode());
        $filename = 'menu-' . $safeCode . '-export.json';

        $response = new StreamedResponse(static function () use ($json): void {
            echo $json;
        });
        $response->headers->set('Content-Type', 'application/json');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        return $response;
    }

    #[Route(path: '/import', name: 'import', methods: ['GET', 'POST'])]
    public function import(Request $request): Response
    {
        $form = $this->createForm(ImportMenuType::class, null, [
            'action' => $this->generateUrl(DashboardRoutes::ROUTE_IMPORT),
        ]);
        $form->handleRequest($request);
        // GET (dialog fetch) sends X-Nowo-Dialog: 1 (or the deprecated ?_modal=1): render the dialog fragment; anything else renders the page.
        $isModal = $this->isDialogRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $file = $data['file'] ?? null;
            if ($file instanceof UploadedFile) {
                $this->importExportRateLimiter->consume($this->getRateLimitKey($request));
                $size = $file->getSize();
                if ($size !== false && $size > $this->importMaxBytes) {
                    $this->addFlash('error', $this->translator->trans('dashboard.import_file_too_large', [
                        '%max%' => (string) (int) ($this->importMaxBytes / 1024 / 1024),
                    ], NowoDashboardMenuBundle::TRANSLATION_DOMAIN));

                    return $this->renderImportResponse($form, $isModal);
                }
                try {
                    $content = $file->getContent();
                    $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException $e) {
                    $this->addFlash('error', $this->translator->trans('dashboard.import_json_error', [
                        '%message%' => $e->getMessage(),
                    ], NowoDashboardMenuBundle::TRANSLATION_DOMAIN));

                    return $this->renderImportResponse($form, $isModal);
                }
                if (!is_array($decoded)) {
                    $this->addFlash('error', $this->translator->trans('dashboard.import_json_invalid', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN));
                } else {
                    $decoded      = MenuImporter::normalizeImportPayload($decoded);
                    $formatErrors = $this->validateImportPayloadFormat($decoded);
                    if ($formatErrors !== []) {
                        foreach ($formatErrors as $formatError) {
                            $this->addFlash('error', $formatError);
                        }

                        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_INDEX, []);
                    }
                    $strategy = ($data['strategy'] ?? null) === MenuImporter::STRATEGY_REPLACE
                        ? MenuImporter::STRATEGY_REPLACE
                        : MenuImporter::STRATEGY_SKIP_EXISTING;
                    // One write unit for the whole file (MenuImporter); a lock conflict answers 409.
                    $result = $this->conflicts()->guard($request, fn (): array => $this->menuImporter->import($decoded, $strategy));
                    foreach ($result['errors'] as $err) {
                        $this->addFlash('error', $err);
                    }
                    if ($result['errors'] === []) {
                        $msg = $this->translator->trans('dashboard.import_done', [
                            '%created%' => $result['created'],
                            '%updated%' => $result['updated'],
                            '%skipped%' => $result['skipped'],
                        ], NowoDashboardMenuBundle::TRANSLATION_DOMAIN);
                        $this->addFlash('success', $msg);
                    }

                    return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_INDEX, []);
                }
            }

            return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_INDEX, []);
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            return $this->renderImportResponse($form, $isModal);
        }

        return $this->renderImportResponse($form, $isModal);
    }

    /**
     * @param FormInterface<mixed> $form
     */
    private function renderImportResponse(FormInterface $form, bool $usePartial): Response
    {
        $view = $form->createView();
        if ($usePartial) {
            return $this->renderPage('import_partial', ['form' => $view], $form);
        }

        return $this->renderPage('import', ['form' => $view, 'page' => $this->pages()->importFormPage($view, $this->webUi()->layout())], $form);
    }

    /**
     * @param array<mixed> $decoded
     *
     * @return list<string>
     */
    private function validateImportPayloadFormat(array $decoded): array
    {
        if (isset($decoded['menu']) && is_array($decoded['menu']) && isset($decoded['items']) && is_array($decoded['items'])) {
            return [];
        }
        if (isset($decoded['menus']) && is_array($decoded['menus'])) {
            return [];
        }
        if (array_is_list($decoded)) {
            return [$this->translator->trans('dashboard.import_format_invalid_root_array', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN)];
        }

        return [$this->translator->trans('dashboard.import_format_expected', [], NowoDashboardMenuBundle::TRANSLATION_DOMAIN)];
    }

    #[Route(path: '/{id}/copy', name: 'menu_copy', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function copyMenu(Request $request, int $id): Response
    {
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $defaults = [
            'code' => $menu->getCode() . '_copy',
            'name' => ($menu->getName() ?? $menu->getCode()) . ' (copy)',
        ];
        $form = $this->createForm(CopyMenuType::class, $defaults, [
            'action' => $this->generateUrl(DashboardRoutes::ROUTE_MENU_COPY, ['id' => $id]),
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $data       = $form->getData();
            $newCode    = trim((string) $data['code']);
            $newName    = isset($data['name']) && $data['name'] !== '' ? trim((string) $data['name']) : null;
            $newContext = $menu->getContext();
            $existing   = $this->menuRepository->findOneByCodeAndContext($newCode, $newContext);
            if ($existing instanceof Menu) {
                $this->addFlash('error', 'A menu with this code and context already exists.');
            } else {
                try {
                    $copy = $this->write($request, fn (EntityManagerInterface $em): Menu => $this->cloneMenuWithItems($em, $menu, $newCode, $newName));
                } catch (UniqueConstraintViolationException) {
                    // A concurrent request took the code + context after the check.
                    $this->addFlash('error', 'A menu with this code and context already exists.');

                    return $this->renderCopyForm($request, $menu, $form);
                }
                $this->addFlash('success', 'Menu copied successfully.');

                return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $copy->getId()]);
            }
        }

        return $this->renderCopyForm($request, $menu, $form);
    }

    /**
     * @param FormInterface<mixed> $form
     */
    private function renderCopyForm(Request $request, Menu $menu, FormInterface $form): Response
    {
        $view = $form->createView();
        if ($this->isDialogRequest($request)) {
            return $this->renderPage('copy_menu_partial', ['menu' => $menu, 'form' => $view], $form);
        }

        return $this->renderPage('copy_menu', ['menu' => $menu, 'form' => $view, 'page' => $this->pages()->copyFormPage($view, $menu, $this->webUi()->layout())], $form);
    }

    /**
     * Clones a menu and all its items (recursively). New menu gets the given code and name; all other fields (including context) are copied from source.
     */
    private function cloneMenuWithItems(EntityManagerInterface $em, Menu $source, string $newCode, ?string $newName): Menu
    {
        $copy = new Menu();
        $copy->setCode($newCode);
        $copy->setName($newName);
        $copy->setIcon($source->getIcon());
        $copy->setClassMenu($source->getClassMenu());
        $copy->setUlId($source->getUlId());
        $copy->setClassItem($source->getClassItem());
        $copy->setClassLink($source->getClassLink());
        $copy->setClassChildren($source->getClassChildren());
        $copy->setClassSection($source->getClassSection());
        $copy->setClassDivider($source->getClassDivider());
        $copy->setClassCurrent($source->getClassCurrent());
        $copy->setClassBranchExpanded($source->getClassBranchExpanded());
        $copy->setClassHasChildren($source->getClassHasChildren());
        $copy->setClassExpanded($source->getClassExpanded());
        $copy->setClassCollapsed($source->getClassCollapsed());
        $copy->setPermissionChecker($source->getPermissionChecker());
        $copy->setDepthLimit($source->getDepthLimit());
        $copy->setCollapsible($source->getCollapsible());
        $copy->setCollapsibleExpanded($source->getCollapsibleExpanded());
        $copy->setNestedCollapsible($source->getNestedCollapsible());
        $copy->setContext($source->getContext() ?? null);
        $copy->setBase(false);

        $em->persist($copy);
        $em->flush();

        $items = $this->menuItemRepository->findAllForMenuOrderedByTreeForExport($source);
        /** @var array<int, MenuItem> $sourceToCopyById */
        $sourceToCopyById = [];

        // First pass: clone scalar fields (without parent relation).
        foreach ($items as $sourceItem) {
            $newItem = new MenuItem();
            $newItem->setMenu($copy);
            $newItem->setPosition($sourceItem->getPosition());
            $newItem->setLabel($sourceItem->getLabel());
            $newItem->setTranslations($sourceItem->getTranslations());
            $newItem->setItemType($sourceItem->getItemType());
            $newItem->setLinkType($sourceItem->getLinkType());
            $newItem->setRouteName($sourceItem->getRouteName());
            $newItem->setRouteParams($sourceItem->getRouteParams());
            $newItem->setExternalUrl($sourceItem->getExternalUrl());
            $newItem->setIcon($sourceItem->getIcon());
            $newItem->setPermissionKeys($sourceItem->getPermissionKeys());
            $newItem->setIsUnanimous($sourceItem->isUnanimous());
            $newItem->setTargetBlank($sourceItem->getTargetBlank());
            $em->persist($newItem);

            $sourceId = $sourceItem->getId();
            if ($sourceId !== null) {
                $sourceToCopyById[$sourceId] = $newItem;
            }
        }

        // Second pass: wire parent relation using in-memory map.
        foreach ($items as $sourceItem) {
            $sourceId = $sourceItem->getId();
            if ($sourceId === null || !isset($sourceToCopyById[$sourceId])) {
                continue;
            }
            $copyItem = $sourceToCopyById[$sourceId];
            $parentId = $sourceItem->getParent()?->getId();
            $copyItem->setParent($parentId !== null ? ($sourceToCopyById[$parentId] ?? null) : null);
        }

        $em->flush();

        return $copy;
    }

    #[Route(path: '/{id}/item/new', name: 'item_new', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    /**
     * Creates a new menu item.
     *
     * New items use the `minimal` form section: label (and per-locale labels when adding a child)
     * plus item type. Link, icon, position (except auto-append order), and permissions are edited afterward (gear / full edit).
     *
     * @param Request $request Incoming request (GET/POST)
     * @param int $id Dashboard menu id
     *
     * @return Response Rendered page/partial or redirect on success
     */
    public function newItem(Request $request, int $id): Response
    {
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $item = new MenuItem();
        $item->setMenu($menu);
        $parentId = $request->query->getInt('parent');
        if ($parentId > 0) {
            $parent = $this->menuItemRepository->find($parentId);
            if ($parent !== null && $parent->getMenu() === $menu) {
                $item->setParent($parent);
            }
        }
        $appRoutes = $this->getAppRoutes();
        $locale    = $request->getLocale();
        $this->generateUrl(DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        $parent    = $item->getParent();
        $isChild   = $parent instanceof MenuItem;
        $actionUrl = $parent instanceof MenuItem && $parent->getId() !== null
            ? $this->generateUrl(DashboardRoutes::ROUTE_ITEM_NEW, ['id' => $id, '_query' => ['parent' => $parent->getId()]])
            : $this->generateUrl(DashboardRoutes::ROUTE_ITEM_NEW, ['id' => $id]);

        // "Add item" always uses a normal Symfony form (not LiveComponent) to avoid translation save issues.
        $includeTranslations = $isChild;
        $form                = $this->createForm(MenuItemType::class, $item, [
            'app_routes'        => $appRoutes,
            'menu'              => $menu,
            'exclude_ids'       => [],
            'locale'            => $locale,
            'available_locales' => $this->locales,
            'action'            => $actionUrl,
            // Keep CSRF consistent across Symfony versions.
            'csrf_token_id'        => 'submit',
            'section'              => 'minimal',
            'include_translations' => $includeTranslations,
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $item->setMenu($menu);
            if ($item->getItemType() === MenuItem::ITEM_TYPE_DIVIDER) {
                $item->normalizeDividerState();
            }

            // One token per rendered form (2.24, REQ-RUNTIME-003 rule 4): the same form posted twice creates one item.
            $submitToken = $form->has(MenuItemType::SUBMIT_TOKEN_FIELD) ? EditVersion::submitToken($form->get(MenuItemType::SUBMIT_TOKEN_FIELD)->getData()) : '';
            try {
                $created = $this->write($request, function (EntityManagerInterface $em) use ($menu, $item, $submitToken): bool {
                    // Append new items at the end of their sibling group, under the menu lock (2.23): two concurrent
                    // appends cannot read the same MAX(position).
                    $this->lockMenu($menu);
                    if ($submitToken !== '' && $this->menuItemRepository->submitTokenExists($submitToken)) {
                        return false;
                    }
                    $item->setSubmitToken($submitToken !== '' ? $submitToken : null);
                    $item->setPosition($this->menuItemRepository->findMaxPositionForParent($menu, $item->getParent()) + 1);
                    $em->persist($item);
                    $em->flush();

                    // If existing siblings have duplicated (e.g. all `0`) positions, reindex them
                    // so the table ordering becomes deterministic.
                    $this->reindexSiblingPositionsIfNeeded($menu, $item->getParent());

                    return true;
                });
            } catch (UniqueConstraintViolationException) {
                // The token's unique key closed a race the check could not see: the same answer as the check.
                $created = false;
            }

            $this->addFlash('success', $created ? 'Item created.' : 'Item already created: the form was submitted twice, so only one item was added.');

            return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }

        $view    = $form->createView();
        $context = [
            'form'              => $view,
            'menu'              => $menu,
            'is_edit'           => false,
            'app_routes'        => $appRoutes,
            'locales'           => $this->locales,
            'item_has_children' => false,
            'section_focus'     => 'minimal',
            'show_translations' => $includeTranslations,
        ];
        if ($this->isDialogRequest($request)) {
            return $this->renderPage('item_form_partial', $context, $form);
        }

        return $this->renderPage('item_form', $context + [
            'page' => $this->pages()->itemFormPage($view, $menu, false, 'minimal', $parent, null, $locale, $this->webUi()->layout()),
        ], $form);
    }

    #[Route(path: '/{id}/item/{itemId}/edit', name: 'item_edit', requirements: ['id' => '\d+', 'itemId' => '\d+'], methods: ['GET', 'POST'])]
    /**
     * Updates an existing menu item.
     *
     * The `section` / `_section` parameter controls which part of the item form is built:
     * - `basic`/`identity`: labels and per-locale translations
     * - `icon`: item type + position + icon
     * - `config`: position + link + permission options
     *
     * @param Request $request Incoming request (GET/POST)
     * @param int $id Dashboard menu id
     * @param int $itemId Item id
     *
     * @return Response Rendered page/partial or redirect on success
     */
    public function editItem(Request $request, int $id, int $itemId): Response
    {
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $item = $this->menuItemRepository->find($itemId);
        if ($item === null || $item->getMenu() !== $menu) {
            $this->addFlash('error', 'Item not found. It may have been deleted or the menu was reset.');

            return $this->redirectToRoute(DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        $appRoutes        = $this->getAppRoutesForItem($item, $this->getAppRoutes());
        $locale           = $request->getLocale();
        $itemHasChildren  = $item->getChildren()->count() > 0;
        $originalParent   = $item->getParent();
        $originalParentId = $originalParent?->getId();
        $sectionFocus     = in_array($request->query->get('section'), ['basic', 'icon', 'config', 'identity'], true)
            ? $request->query->get('section')
            : null;
        if ($sectionFocus === null && $request->isMethod('POST')) {
            $sectionFocus = $this->postedSection($request, 'menu_item', ['basic', 'icon', 'config', 'identity']);
        }

        // Icon section uses a normal Symfony form to ensure the icon-selector widget refreshes correctly
        // when the modal content changes. LiveComponent is only used for the config (gear) section on GET.
        $useLiveComponent = $request->isMethod('GET') && $this->itemFormLiveComponentEnabled && $sectionFocus === 'config';
        if ($useLiveComponent) {
            $liveContext = [
                'menu'              => $menu,
                'item'              => $item,
                'app_routes'        => $appRoutes,
                'exclude_ids'       => [],
                'locale'            => $locale,
                'is_edit'           => true,
                'item_has_children' => $itemHasChildren,
                'action_url'        => $this->generateUrl(DashboardRoutes::ROUTE_ITEM_EDIT, ['id' => $id, 'itemId' => $itemId]),
                'redirect_to_url'   => $this->generateUrl(DashboardRoutes::ROUTE_SHOW, ['id' => $id]),
                'locales'           => $this->locales,
                'section_focus'     => $sectionFocus,
            ];
            if ($this->isDialogRequest($request)) {
                return $this->renderPage('item_form_live', $liveContext);
            }

            // Full page: UiKit 2.2 body-only form page — the Live component renders its own form (Live save action,
            // then redirect_to_url), submit and cancel (link back to the menu) inside the form panel.
            return $this->renderPage('item_form', $liveContext + [
                'live' => true,
                'form' => null,
                'page' => $this->pages()->itemFormPage(null, $menu, true, 'config', $item->getParent(), $item, $locale, $this->webUi()->layout()),
            ]);
        }

        $form = $this->createForm(MenuItemType::class, $item, [
            'app_routes'        => $appRoutes,
            'menu'              => $menu,
            'exclude_ids'       => [],
            'locale'            => $locale,
            'available_locales' => $this->locales,
            'action'            => $this->generateUrl(DashboardRoutes::ROUTE_ITEM_EDIT, ['id' => $id, 'itemId' => $itemId]),
            // Keep CSRF consistent across Symfony versions.
            'csrf_token_id' => 'submit',
            'section'       => $sectionFocus,
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if ($item->getItemType() === MenuItem::ITEM_TYPE_DIVIDER) {
                $item->normalizeDividerState();
            }
            if ($item->getItemType() === MenuItem::ITEM_TYPE_LINK && $item->getChildren()->count() > 0) {
                $item->setLinkType(null);
                $item->setRouteName(null);
                $item->setRouteParams(null);
                $item->setExternalUrl(null);
            }
            $parentChanged = $originalParentId !== $item->getParent()?->getId();

            // Guard against partial / unmapped form listeners: update translations directly
            // from Symfony form field values when editing labels identity.
            if (($sectionFocus === 'basic' || $sectionFocus === 'identity') && $form->has('basic')) {
                $existingTranslations = $item->getTranslations() ?? [];
                $foundAny             = false;
                $basicForm            = $form->get('basic');
                foreach ($this->locales as $locale) {
                    $fieldName = 'label_' . $locale;
                    if (!$basicForm->has($fieldName)) {
                        continue;
                    }

                    $foundAny = true;
                    $value    = $basicForm->get($fieldName)->getData();
                    if ($value === null || trim((string) $value) === '') {
                        unset($existingTranslations[$locale]);
                        continue;
                    }

                    $existingTranslations[$locale] = (string) $value;
                }
                if ($foundAny) {
                    $item->setTranslations($existingTranslations === [] ? null : $existingTranslations);
                }
            }

            $baseVersion = $form->has(MenuType::BASE_VERSION_FIELD) ? EditVersion::posted($form->get(MenuType::BASE_VERSION_FIELD)->getData()) : null;
            // Bumped before the unit starts, with the form's other changes: the unit computes the change sets of the
            // managed entities when it begins, and a change made after that would replace them (2.24).
            $item->bumpEditVersion();
            try {
                $this->write($request, function (EntityManagerInterface $em) use ($menu, $item, $sectionFocus, $parentChanged, $originalParent, $baseVersion): void {
                    $this->lockMenu($menu);
                    // The form was built from the stored version, read under the lock (2.24, rule 4): an admin who saved
                    // meanwhile wins, and this save changes nothing (the stale answer drops the entity).
                    EditVersion::assertCurrent($this->menuItemRepository->storedEditVersion((int) $item->getId()), $baseVersion);
                    // When moving an item between parents via the config (gear) section, the position field isn't part
                    // of that form submission, so we append it (read under the menu lock, 2.23).
                    if ($sectionFocus === 'config' && $parentChanged) {
                        $item->setPosition($this->menuItemRepository->findMaxPositionForParent($menu, $item->getParent()) + 1);
                        // The unit computed the change sets when it began, and Doctrine keeps only the latest one of an
                        // entity: merge the position into the form's changes (the new parent, the other fields) instead
                        // of letting it replace them at the flush below (2.24; lost in 2.23).
                        $em->getUnitOfWork()->recomputeSingleEntityChangeSet($em->getClassMetadata(MenuItem::class), $item);
                    }
                    $em->flush();

                    $this->reindexSiblingPositionsIfNeeded($menu, $item->getParent());
                    if ($parentChanged) {
                        $this->reindexSiblingPositionsIfNeeded($menu, $originalParent);
                    }
                });
            } catch (StaleEditException) {
                return $this->staleEditAnswer($item, $id, 'This item was changed by someone else while you were editing it. Reload it and apply your change again.');
            }

            $this->addFlash('success', 'Item updated.');

            return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }

        $view    = $form->createView();
        $context = [
            'form'              => $view,
            'menu'              => $menu,
            'is_edit'           => true,
            'app_routes'        => $appRoutes,
            'locales'           => $this->locales,
            'item_has_children' => $itemHasChildren,
            'section_focus'     => $sectionFocus,
        ];
        if ($this->isDialogRequest($request)) {
            return $this->renderPage('item_form_partial', $context, $form);
        }

        return $this->renderPage('item_form', $context + [
            'page' => $this->pages()->itemFormPage($view, $menu, true, is_string($sectionFocus) ? $sectionFocus : null, $item->getParent(), $item, $request->getLocale(), $this->webUi()->layout()),
        ], $form);
    }

    #[Route(path: '/{id}/item/{itemId}/delete', name: 'item_delete', requirements: ['id' => '\d+', 'itemId' => '\d+'], methods: ['POST'])]
    public function deleteItem(Request $request, int $id, int $itemId): RedirectResponse
    {
        $form = $this->createActionForm(
            $this->generateUrl(DashboardRoutes::ROUTE_ITEM_DELETE, ['id' => $id, 'itemId' => $itemId]),
            'delete_item_' . $itemId,
        );
        $form->handleRequest($request);
        $this->assertSubmittedValidActionForm($form);
        $menu = $this->menuRepository->findOneById($id);
        if (!$menu instanceof Menu) {
            throw $this->createNotFoundException('Menu not found.');
        }
        $item = $this->menuItemRepository->find($itemId);
        if ($item === null || $item->getMenu() !== $menu) {
            $this->addFlash('error', 'Item not found. It may have been deleted or the menu was reset.');

            return $this->redirectToRoute(DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
        }
        $this->write($request, function (EntityManagerInterface $em) use ($menu, $item): void {
            $this->lockMenu($menu);
            $em->remove($item);
        });
        $this->addFlash('success', 'Item deleted.');

        return $this->redirectToRefererOr($request, DashboardRoutes::ROUTE_SHOW, ['id' => $id]);
    }

    /**
     * @return FormInterface<mixed>
     */
    private function createActionForm(string $action, string $csrfTokenId): FormInterface
    {
        return $this->createForm(DashboardActionType::class, null, [
            'action'        => $action,
            'csrf_token_id' => $csrfTokenId,
        ]);
    }

    /**
     * @param FormInterface<mixed> $form
     */
    private function assertSubmittedValidActionForm(FormInterface $form): void
    {
        if (!$form->isSubmitted() || !$form->isValid()) {
            throw new AccessDeniedException('Invalid CSRF token.');
        }
    }

    /**
     * @return array<string, array{label: string, params: list<string>}> Map of route name => { label, params }
     */
    private function getAppRoutes(): array
    {
        $routes     = [];
        $collection = $this->router->getRouteCollection();
        foreach ($collection as $name => $route) {
            if ($this->isRouteNameExcluded($name)) {
                continue;
            }
            $path   = $route->getPath();
            $label  = $path !== '/' ? $name . ' (' . $path . ')' : $name;
            $params = [];
            if (preg_match_all('/\{(\w+)\}/', $path, $m)) {
                $params = array_values(array_unique($m[1]));
            }
            $routes[$name] = ['label' => $label, 'params' => $params];
        }
        ksort($routes, SORT_NATURAL);

        return $routes;
    }

    private function isRouteNameExcluded(string $routeName): bool
    {
        foreach ($this->routeNameExcludePatterns as $pattern) {
            $p = trim((string) $pattern);
            if ($p === '') {
                continue;
            }

            // Support both full PCRE patterns (e.g. "#^web_profiler#") and "regex snippets"
            // (e.g. "^web_profiler") by retrying with a delimiter when preg_match fails.
            $matched = @preg_match($p, $routeName);
            if ($matched === 1) {
                return true;
            }

            // If it's already a delimited regex and didn't match, don't retry.
            if ($matched !== false) {
                continue;
            }

            $first       = $p[0] ?? '';
            $last        = $p[strlen($p) - 1] ?? '';
            $isDelimited = $first !== '' && $first === $last && in_array($first, ['/', '#', '~', '%', '@', '!'], true);
            if ($isDelimited) {
                continue;
            }

            $wrapped = '#' . str_replace('#', '\\#', $p) . '#';
            if (@preg_match($wrapped, $routeName) === 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<string, array{label: string, params: list<string>}> $appRoutes
     *
     * @return array<string, array{label: string, params: list<string>}>
     */
    private function getAppRoutesForItem(MenuItem $item, array $appRoutes): array
    {
        $current = $item->getRouteName();
        if ($current !== null && $current !== '' && !isset($appRoutes[$current])) {
            $appRoutes[$current] = ['label' => $current . ' (current)', 'params' => []];
            ksort($appRoutes, SORT_NATURAL);
        }

        return $appRoutes;
    }

    /**
     * Reindexes positions within the given sibling group when duplicates exist.
     *
     * This makes ordering deterministic (useful when existing data has all `position = 0`).
     *
     * @return bool true if any position was modified
     */
    private function reindexSiblingPositionsIfNeeded(Menu $menu, ?MenuItem $parent): bool
    {
        $dummy = new MenuItem();
        $dummy->setMenu($menu);
        $dummy->setParent($parent);

        $siblings = $this->menuItemRepository->findSiblingsByPosition($dummy);
        if ($siblings === []) {
            return false;
        }

        $uniquePositions = [];
        foreach ($siblings as $sibling) {
            $uniquePositions[$sibling->getPosition()] = true;
        }

        // If every position is unique, keep the user's ordering (gaps don't matter).
        if (count($uniquePositions) === count($siblings)) {
            return false;
        }

        foreach ($siblings as $i => $sibling) {
            $sibling->setPosition($i);
        }

        return true;
    }

    private function getRateLimitKey(Request $request): string
    {
        try {
            $user = $this->getUser();
            if ($user instanceof UserInterface) {
                return 'user:' . $user->getUserIdentifier();
            }
        } catch (Throwable) {
            // No SecurityBundle or no token storage: use IP only
        }

        return 'ip:' . ($request->getClientIp() ?? 'anon');
    }

    /**
     * @return array<string, mixed>
     */
    private function snapshotMenuForBaseProtection(Menu $menu): array
    {
        return [
            'code'                      => $menu->getCode(),
            'name'                      => $menu->getName(),
            'context'                   => $menu->getContext(),
            'icon'                      => $menu->getIcon(),
            'classMenu'                 => $menu->getClassMenu(),
            'ulId'                      => $menu->getUlId(),
            'classItem'                 => $menu->getClassItem(),
            'classLink'                 => $menu->getClassLink(),
            'classChildren'             => $menu->getClassChildren(),
            'classSectionChildren'      => $menu->getClassSectionChildren(),
            'classSectionChildItem'     => $menu->getClassSectionChildItem(),
            'classSectionChildLink'     => $menu->getClassSectionChildLink(),
            'classSectionLabel'         => $menu->getClassSectionLabel(),
            'classSection'              => $menu->getClassSection(),
            'classDivider'              => $menu->getClassDivider(),
            'classCurrent'              => $menu->getClassCurrent(),
            'classBranchExpanded'       => $menu->getClassBranchExpanded(),
            'classHasChildren'          => $menu->getClassHasChildren(),
            'classExpanded'             => $menu->getClassExpanded(),
            'classCollapsed'            => $menu->getClassCollapsed(),
            'permissionChecker'         => $menu->getPermissionChecker(),
            'depthLimit'                => $menu->getDepthLimit(),
            'collapsible'               => $menu->getCollapsible(),
            'collapsibleExpanded'       => $menu->getCollapsibleExpanded(),
            'nestedCollapsible'         => $menu->getNestedCollapsible(),
            'nestedCollapsibleSections' => $menu->getNestedCollapsibleSections(),
        ];
    }

    /**
     * @param array<string, mixed> $snapshot
     */
    private function restoreMenuFromSnapshot(Menu $menu, array $snapshot): void
    {
        $menu->setCode((string) ($snapshot['code'] ?? ''));
        $menu->setName(is_string($snapshot['name'] ?? null) ? $snapshot['name'] : null);
        $menu->setContext(is_array($snapshot['context'] ?? null) ? $snapshot['context'] : null);
        $menu->setIcon(is_string($snapshot['icon'] ?? null) ? $snapshot['icon'] : null);
        $menu->setClassMenu(is_string($snapshot['classMenu'] ?? null) ? $snapshot['classMenu'] : null);
        $menu->setUlId(is_string($snapshot['ulId'] ?? null) ? $snapshot['ulId'] : null);
        $menu->setClassItem(is_string($snapshot['classItem'] ?? null) ? $snapshot['classItem'] : null);
        $menu->setClassLink(is_string($snapshot['classLink'] ?? null) ? $snapshot['classLink'] : null);
        $menu->setClassChildren(is_string($snapshot['classChildren'] ?? null) ? $snapshot['classChildren'] : null);
        $menu->setClassSectionChildren(is_string($snapshot['classSectionChildren'] ?? null) ? $snapshot['classSectionChildren'] : null);
        $menu->setClassSectionChildItem(is_string($snapshot['classSectionChildItem'] ?? null) ? $snapshot['classSectionChildItem'] : null);
        $menu->setClassSectionChildLink(is_string($snapshot['classSectionChildLink'] ?? null) ? $snapshot['classSectionChildLink'] : null);
        $menu->setClassSectionLabel(is_string($snapshot['classSectionLabel'] ?? null) ? $snapshot['classSectionLabel'] : null);
        $menu->setClassSection(is_string($snapshot['classSection'] ?? null) ? $snapshot['classSection'] : null);
        $menu->setClassDivider(is_string($snapshot['classDivider'] ?? null) ? $snapshot['classDivider'] : null);
        $menu->setClassCurrent(is_string($snapshot['classCurrent'] ?? null) ? $snapshot['classCurrent'] : null);
        $menu->setClassBranchExpanded(is_string($snapshot['classBranchExpanded'] ?? null) ? $snapshot['classBranchExpanded'] : null);
        $menu->setClassHasChildren(is_string($snapshot['classHasChildren'] ?? null) ? $snapshot['classHasChildren'] : null);
        $menu->setClassExpanded(is_string($snapshot['classExpanded'] ?? null) ? $snapshot['classExpanded'] : null);
        $menu->setClassCollapsed(is_string($snapshot['classCollapsed'] ?? null) ? $snapshot['classCollapsed'] : null);
        $menu->setPermissionChecker(is_string($snapshot['permissionChecker'] ?? null) ? $snapshot['permissionChecker'] : null);
        $menu->setDepthLimit(is_int($snapshot['depthLimit'] ?? null) ? $snapshot['depthLimit'] : null);
        $menu->setCollapsible(is_bool($snapshot['collapsible'] ?? null) ? $snapshot['collapsible'] : null);
        $menu->setCollapsibleExpanded(is_bool($snapshot['collapsibleExpanded'] ?? null) ? $snapshot['collapsibleExpanded'] : null);
        $menu->setNestedCollapsible(is_bool($snapshot['nestedCollapsible'] ?? null) ? $snapshot['nestedCollapsible'] : null);
        $menu->setNestedCollapsibleSections(is_bool($snapshot['nestedCollapsibleSections'] ?? null) ? $snapshot['nestedCollapsibleSections'] : null);
    }
}
