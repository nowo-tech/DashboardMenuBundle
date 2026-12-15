<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Tests\Controller\Dashboard;

use ArrayObject;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;
use Nowo\DashboardMenuBundle\Concurrency\DashboardMenuConflictAnswer;
use Nowo\DashboardMenuBundle\Concurrency\DashboardMenuTransaction;
use Nowo\DashboardMenuBundle\Controller\Dashboard\DashboardRoutes;
use Nowo\DashboardMenuBundle\Controller\Dashboard\MenuDashboardController;
use Nowo\DashboardMenuBundle\Entity\Menu;
use Nowo\DashboardMenuBundle\Entity\MenuItem;
use Nowo\DashboardMenuBundle\Form\DashboardActionType;
use Nowo\DashboardMenuBundle\Form\MenuType;
use Nowo\DashboardMenuBundle\Form\SearchQueryType;
use Nowo\DashboardMenuBundle\Repository\MenuItemRepository;
use Nowo\DashboardMenuBundle\Repository\MenuRepository;
use Nowo\DashboardMenuBundle\Service\ImportExportRateLimiter;
use Nowo\DashboardMenuBundle\Service\MenuExporter;
use Nowo\DashboardMenuBundle\Service\MenuImporter;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuConfig;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface;
use Nowo\DashboardMenuBundle\Tests\Support\MutableDashboardMenuConfigProvider;
use Nowo\DashboardMenuBundle\Tests\Unit\Concurrency\StorageErrors;
use Nowo\DashboardMenuBundle\View\DashboardWebUi;
use Nowo\TransactionDoctrine\Symfony\Conflict\ConflictResponsePolicy;
use Nowo\UiKitBundle\Dialog\RemoteDialog;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\DependencyInjection\Exception\ServiceNotFoundException;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

use function in_array;

final class MenuDashboardControllerTest extends TestCase
{
    public function testGetDashboardRoutesReturnsExpectedKeys(): void
    {
        $controller = $this->createController();
        $routes     = $this->invokePrivate($controller, 'getDashboardRoutes');

        self::assertSame(DashboardRoutes::ROUTE_INDEX, $routes['index']);
        self::assertSame(DashboardRoutes::ROUTE_SHOW, $routes['show']);
        self::assertSame(DashboardRoutes::ROUTE_MENU_NEW, $routes['menu_new']);
        self::assertSame(DashboardRoutes::ROUTE_ITEM_DELETE, $routes['item_delete']);
        self::assertSame(DashboardRoutes::ROUTE_ITEMS_REINDEX_POSITIONS, $routes['items_reindex_positions']);
        self::assertSame(DashboardRoutes::ROUTE_ITEMS_CHECK_PARENT_CYCLES, $routes['items_check_parent_cycles']);
        self::assertSame(DashboardRoutes::ROUTE_ITEMS_REORDER_TREE, $routes['items_reorder_tree']);
        self::assertSame(DashboardRoutes::ROUTE_SHOW_ITEMS_REORDER, $routes['show_items_reorder']);
    }

    public function testGetModalClassesMapsSizesToBootstrapClasses(): void
    {
        $classes = $this->invokeResolveModalClasses([
            'menu_form' => 'lg',
            'copy'      => 'normal',
            'item_form' => 'xl',
            'delete'    => 'normal',
        ]);

        self::assertSame('modal-lg', $classes['menu_form']);
        self::assertSame('', $classes['copy']);
        self::assertSame('modal-xl', $classes['item_form']);
        self::assertSame('', $classes['delete']);
    }

    public function testGetModalClassesUsesDefaultsWhenKeysMissing(): void
    {
        $classes = $this->invokeResolveModalClasses([]);

        self::assertSame('', $classes['menu_form']);
        self::assertSame('modal-lg', $classes['item_form']);
    }

    public function testGetModalClassesMapsXlToModalXl(): void
    {
        $classes = $this->invokeResolveModalClasses(['item_form' => 'xl']);
        self::assertSame('modal-xl', $classes['item_form']);
    }

    public function testComputeItemDepths(): void
    {
        $root = new MenuItem();
        $root->setLabel('Root');
        $this->setId($root, 1);
        $child = new MenuItem();
        $child->setLabel('Child');
        $child->setParent($root);
        $this->setId($child, 2);

        $controller = $this->createController();
        $depths     = $this->invokePrivate($controller, 'computeItemDepths', [[$root, $child]]);

        self::assertSame([1 => 0, 2 => 1], $depths);
    }

    public function testComputeItemDepthsSkipsNullId(): void
    {
        $item = new MenuItem();
        $item->setLabel('NoId');
        $controller = $this->createController();
        $depths     = $this->invokePrivate($controller, 'computeItemDepths', [[$item]]);

        self::assertSame([], $depths);
    }

    public function testComputeSiblingMaps(): void
    {
        $a = new MenuItem();
        $this->setId($a, 1);
        $b = new MenuItem();
        $this->setId($b, 2);
        $c = new MenuItem();
        $this->setId($c, 3);

        $controller = $this->createController();
        $result     = $this->invokePrivate($controller, 'computeSiblingMaps', [[$a, $b, $c]]);

        self::assertNull($result['prev'][1]);
        self::assertSame(2, $result['next'][1]);
        self::assertSame(1, $result['prev'][2]);
        self::assertSame(3, $result['next'][2]);
        self::assertSame(2, $result['prev'][3]);
        self::assertNull($result['next'][3]);
    }

    public function testComputeParentLabels(): void
    {
        $root = new MenuItem();
        $root->setLabel('Root');
        $this->setId($root, 1);
        $child = new MenuItem();
        $child->setParent($root);
        $this->setId($child, 2);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->with('dashboard.root')->willReturn('— Raíz —');
        $controller = $this->createController(translator: $translator);
        $labels     = $this->invokePrivate($controller, 'computeParentLabels', [[$root, $child], 'en']);

        self::assertSame('— Raíz —', $labels[1]);
        self::assertSame('Root', $labels[2]);
    }

    public function testComputeParentLabelsSkipsNullId(): void
    {
        $item = new MenuItem();
        $item->setLabel('NoId');
        $translator = $this->createMock(TranslatorInterface::class);
        $controller = $this->createController(translator: $translator);
        $labels     = $this->invokePrivate($controller, 'computeParentLabels', [[$item], 'en']);
        self::assertSame([], $labels);
    }

    public function testIsRouteNameExcludedReturnsTrueWhenPatternMatches(): void
    {
        $controller = $this->createController(routeNameExcludePatterns: ['#^_#', '#^web_profiler#']);
        self::assertTrue($this->invokePrivate($controller, 'isRouteNameExcluded', ['_internal']));
        self::assertTrue($this->invokePrivate($controller, 'isRouteNameExcluded', ['web_profiler_main']));
    }

    public function testIsRouteNameExcludedSupportsUndelimitedRegexSnippets(): void
    {
        // Demo configs use regex "snippets" without delimiters (e.g. "^_" instead of "#^_#").
        $controller = $this->createController(routeNameExcludePatterns: ['^_', '^web_profiler']);
        self::assertTrue($this->invokePrivate($controller, 'isRouteNameExcluded', ['_internal']));
        self::assertTrue($this->invokePrivate($controller, 'isRouteNameExcluded', ['web_profiler_main']));
    }

    public function testIsRouteNameExcludedSkipsEmptyPatterns(): void
    {
        $controller = $this->createController(routeNameExcludePatterns: ['   ']);
        self::assertFalse($this->invokePrivate($controller, 'isRouteNameExcluded', ['_internal']));
    }

    public function testIsRouteNameExcludedContinuesWhenDelimitedPatternIsInvalid(): void
    {
        // Hits the "$isDelimited => continue" branch when preg_match($p, ...) fails.
        // Use an invalid delimited regex (starts/ends with "#", but content is invalid).
        $controller = $this->createController(routeNameExcludePatterns: ['#[a-#']);
        self::assertFalse($this->invokePrivate($controller, 'isRouteNameExcluded', ['_internal']));
    }

    public function testIsRouteNameExcludedReturnsFalseWhenNoPatternMatches(): void
    {
        $controller = $this->createController(routeNameExcludePatterns: ['#^_#']);
        self::assertFalse($this->invokePrivate($controller, 'isRouteNameExcluded', ['app_home']));
    }

    public function testGetAppRoutesForItemAddsCurrentRouteWhenMissing(): void
    {
        $item = new MenuItem();
        $item->setRouteName('my_custom_route');
        $controller = $this->createController();
        $appRoutes  = ['app_home' => ['label' => 'Home', 'params' => []]];
        $result     = $this->invokePrivate($controller, 'getAppRoutesForItem', [$item, $appRoutes]);

        self::assertArrayHasKey('my_custom_route', $result);
        self::assertSame('my_custom_route (current)', $result['my_custom_route']['label']);
    }

    public function testGetAppRoutesForItemDoesNotAddWhenRouteExists(): void
    {
        $item = new MenuItem();
        $item->setRouteName('app_home');
        $controller = $this->createController();
        $appRoutes  = ['app_home' => ['label' => 'Home', 'params' => []]];
        $result     = $this->invokePrivate($controller, 'getAppRoutesForItem', [$item, $appRoutes]);

        self::assertCount(1, $result);
        self::assertSame('Home', $result['app_home']['label']);
    }

    public function testIndexWithPaginationEnabled(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([]);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            paginationEnabled: true,
            paginationPerPage: 10,
        );
        $this->setControllerContainer($controller);

        $request  = Request::create('/');
        $response = $controller->index($request);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testIndexAsksTheSettingsPortOnEveryRequestWithoutARebuild(): void
    {
        $limits   = [];
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturnCallback(static function (string $search, int $offset, int $limit) use (&$limits): array {
            $limits[] = $limit;

            return [];
        });
        $provider   = new MutableDashboardMenuConfigProvider();
        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: true, paginationPerPage: 20, settings: $provider);
        $this->setControllerContainer($controller);

        $controller->index(Request::create('/'));
        $provider->config = new DashboardMenuConfig(75);
        $controller->index(Request::create('/'));
        $provider->config = new DashboardMenuConfig(0);
        $controller->index(Request::create('/'));
        $provider->config = new DashboardMenuConfig();
        $controller->index(Request::create('/'));

        self::assertSame([20, 75, 1, 20], $limits, 'no override: configured; stored: clamped; a stored 0 is never "load all"');
    }

    public function testStoredPageSizeNeverReEnablesADisabledPagination(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->expects(self::never())->method('countForDashboard');
        $menuRepo->expects(self::once())->method('findForDashboard')->with('', 0)->willReturn([]);
        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: false, settings: new MutableDashboardMenuConfigProvider(new DashboardMenuConfig(5)));
        $this->setControllerContainer($controller);

        self::assertSame(200, $controller->index(Request::create('/'))->getStatusCode());
    }

    public function testIndexWithPaginationDisabled(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findForDashboard')->with('', 0)->willReturn([]);

        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: false);
        $this->setControllerContainer($controller);

        $request  = Request::create('/');
        $response = $controller->index($request);

        self::assertSame(200, $response->getStatusCode());
    }

    public function testIndexWithPaginationAndTotalPagesCapsPage(): void
    {
        $menu = new Menu();
        $menu->setCode('one');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->with('')->willReturn(5);
        $menuRepo->method('findForDashboard')->willReturnCallback(static function (string $search, int $offset, int $limit) use ($menu): array {
            self::assertLessThanOrEqual(2, $limit);

            return $offset === 0 ? [$menu] : [];
        });

        $controller = $this->createController(
            menuRepository: $menuRepo,
            paginationEnabled: true,
            paginationPerPage: 2,
        );
        $this->setControllerContainer($controller);

        $request  = Request::create('/?page=99');
        $response = $controller->index($request);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testShowThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller);

        $this->expectException(NotFoundHttpException::class);
        $controller->show(999, Request::create('/'));
    }

    public function testShowRendersWhenMenuFound(): void
    {
        $menu = new Menu();
        $menu->setCode('nav');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller);

        $response = $controller->show(1, Request::create('/'));

        self::assertSame(200, $response->getStatusCode());
    }

    public function testShowItemsReorderRendersWhenMenuFound(): void
    {
        $menu = new Menu();
        $menu->setCode('nav');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller);

        $response = $controller->showItemsReorder(1);

        self::assertSame(200, $response->getStatusCode());
    }

    public function testIndexBuildsSearchAndDeleteForms(): void
    {
        $menu = new Menu();
        $menu->setCode('main');
        $this->setId($menu, 1);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->with('abc')->willReturn(1);
        $menuRepo->method('findForDashboard')->with('abc', 0, 10)->willReturn([$menu]);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('countForMenus')->with([1])->willReturn([1 => 0]);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            paginationEnabled: true,
            paginationPerPage: 10,
        );

        $calls = [];
        $this->setControllerContainerWithDynamicFormFactory($controller, function (string $type, mixed $data = null, array $options = []) use (&$calls): FormInterface {
            $calls[] = ['type' => $type, 'data' => $data, 'options' => $options];

            return $this->createSubmittedValidFormStub($type === SearchQueryType::class ? ['q' => 'abc'] : []);
        });

        $response = $controller->index(Request::create('/?q=abc'));

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(SearchQueryType::class, $calls[0]['type']);
        self::assertContains(DashboardActionType::class, array_column($calls, 'type'));
    }

    public function testItemsReorderTreeUsesSortableTreeFormData(): void
    {
        $menu = new Menu();
        $menu->setCode('nav');
        $this->setId($menu, 1);

        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 10);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->with($menu, 'en')->willReturn([$item]);
        $itemRepo->expects(self::once())->method('applyTreeLayout')->with($menu, [
            ['id' => 10, 'parent_id' => null, 'position' => 0],
        ], 100);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('flush');

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub([
            'tree' => '[{"id":10,"parentId":null,"position":0}]',
        ]));

        $response = $controller->itemsReorderTree($this->createPostRequestWithCsrf(), 1);

        self::assertSame(302, $response->getStatusCode());
    }

    public function testDeleteMenuThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $this->expectException(NotFoundHttpException::class);
        $controller->deleteMenu($this->createPostRequestWithCsrf(), 999);
    }

    public function testDeleteMenuRemovesAndRedirects(): void
    {
        $menu = new Menu();
        $menu->setCode('del');
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('remove')->with($menu);
        $em->expects(self::once())->method('flush');

        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $response = $controller->deleteMenu($this->createPostRequestWithCsrf(), 1);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testDeleteMenuDoesNotRemoveBaseMenu(): void
    {
        $menu = new Menu();
        $menu->setCode('base');
        $menu->setBase(true);
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('remove');
        $em->expects(self::never())->method('flush');

        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $response = $controller->deleteMenu($this->createPostRequestWithCsrf(), 1);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testItemMoveUpWhenAlreadyFirstRedirectsWithInfo(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 10);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(10)->willReturn($item);
        $itemRepo->method('findSiblingsByPosition')->with($item)->willReturn([$item]);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $controller->itemMoveUp($this->createPostRequestWithCsrf(), 1, 10);
    }

    public function testItemMoveDownWhenAlreadyLastRedirectsWithInfo(): void
    {
        $menu = new Menu();
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 10);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(10)->willReturn($item);
        $itemRepo->method('findSiblingsByPosition')->with($item)->willReturn([$item]);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $controller->itemMoveDown($this->createPostRequestWithCsrf(), 1, 10);
    }

    public function testItemMoveUpThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $this->expectException(NotFoundHttpException::class);
        $controller->itemMoveUp($this->createPostRequestWithCsrf(), 999, 1);
    }

    public function testItemMoveUpWhenItemNotFoundRedirectsWithError(): void
    {
        $menu     = new Menu();
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(999)->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $controller->itemMoveUp($this->createPostRequestWithCsrf(), 1, 999);
    }

    public function testItemMoveDownThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $this->expectException(NotFoundHttpException::class);
        $controller->itemMoveDown($this->createPostRequestWithCsrf(), 999, 1);
    }

    public function testItemMoveUpWhenItemBelongsToOtherMenuRedirectsWithError(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $otherMenu = new Menu();
        $otherMenu->setCode('other');
        $item = new MenuItem();
        $item->setMenu($otherMenu);
        $this->setId($item, 10);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(10)->willReturn($item);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $controller->itemMoveUp($this->createPostRequestWithCsrf(), 1, 10);
    }

    public function testItemMoveDownWhenItemBelongsToOtherMenuRedirectsWithError(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $otherMenu = new Menu();
        $item      = new MenuItem();
        $item->setMenu($otherMenu);
        $this->setId($item, 10);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(10)->willReturn($item);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $controller->itemMoveDown($this->createPostRequestWithCsrf(), 1, 10);
    }

    public function testEditMenuThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller);

        $this->expectException(NotFoundHttpException::class);
        $controller->editMenu(Request::create('/999/edit'), 999);
    }

    public function testEditMenuRendersFormOnGet(): void
    {
        $menu = new Menu();
        $menu->setCode('edit');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller);

        $response = $controller->editMenu(Request::create('/1/edit'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testNewMenuRendersFormOnGet(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([]);
        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: true);
        $this->setControllerContainer($controller);
        $response = $controller->newMenu(Request::create('/menu/new'));
        self::assertSame(200, $response->getStatusCode());
    }

    public function testNewMenuSubmittedWithEmptyCodeAddsFlashAndRenders(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([]);
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: true);
        $this->setControllerContainer($controller, $form);
        $response = $controller->newMenu(Request::create('/menu/new', 'POST'));
        self::assertSame(200, $response->getStatusCode());
    }

    public function testNewMenuSubmittedValidWithNewCodePersistsAndRedirects(): void
    {
        $menu = new Menu();
        $menu->setCode('newcode');
        $menu->setContext([]);
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([]);
        $menuRepo->method('findOneByCodeAndContext')->with('newcode', self::anything())->willReturn(null);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('persist')->with(self::callback(static fn ($m): bool => $m instanceof Menu && $m->getCode() === 'newcode'));
        $em->expects(self::once())->method('flush');

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn($menu);

        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em, paginationEnabled: true);
        $this->setControllerContainer($controller, $form);

        $response = $controller->newMenu(Request::create('/menu/new', 'POST'));
        self::assertSame(302, $response->getStatusCode());
    }

    public function testNewMenuSubmittedValidWithDuplicateCodeAddsFormErrorAndRenders(): void
    {
        $menu = new Menu();
        $menu->setCode('dup');
        $menu->setContext([]);
        $existing = new Menu();
        $existing->setCode('dup');
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($existing, 2);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([]);
        $menuRepo->method('findOneByCodeAndContext')->with('dup', self::anything())->willReturn($existing);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn($menu);
        $form->method('addError')->willReturnSelf();

        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: true);
        $this->setControllerContainer($controller, $form);

        $response = $controller->newMenu(Request::create('/menu/new', 'POST'));
        self::assertSame(200, $response->getStatusCode());
    }

    public function testNewMenuWithPartialQueryRendersPartial(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([]);
        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: true);
        $this->setControllerContainer($controller);
        $response = $controller->newMenu(Request::create('/menu/new?_partial=1'));
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditMenuWithPartialQueryRendersPartial(): void
    {
        $menu = new Menu();
        $menu->setCode('edit');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller);
        $response = $controller->editMenu(Request::create('/1/edit?_partial=1'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditMenuSubmittedValidFlushesAndRedirects(): void
    {
        $menu = new Menu();
        $menu->setCode('mine');
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->with('mine', self::anything())->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('flush');
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);
        $response = $controller->editMenu(Request::create('/1/edit', 'POST'), 1);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testEditMenuSubmittedWithDuplicateCodeAddsErrorAndRenders(): void
    {
        $menu = new Menu();
        $menu->setCode('dup');
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);
        $other = new Menu();
        $other->setCode('dup');
        $ref->setValue($other, 2);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->with('dup', self::anything())->willReturn($other);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('addError')->willReturnSelf();
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $form);
        $response = $controller->editMenu(Request::create('/1/edit', 'POST'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditMenuWhenBaseRestoresOriginalCodeBeforeCheck(): void
    {
        $menu = new Menu();
        $menu->setCode('original');
        $menu->setBase(true);
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->with('original', self::anything())->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('flush');
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);
        $response = $controller->editMenu(Request::create('/1/edit', 'POST'), 1);
        self::assertSame(302, $response->getStatusCode());
        self::assertSame('original', $menu->getCode());
    }

    public function testEditMenuWhenBaseOnlyAllowsUnsettingBaseFlag(): void
    {
        $menu = new Menu();
        $menu->setCode('original');
        $menu->setName('Original name');
        $menu->setBase(true);
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->with('original', self::anything())->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('flush');

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnCallback(static function () use ($form, $menu): FormInterface {
            $menu->setCode('changed');
            $menu->setName('Changed name');
            $menu->setBase(false);

            return $form;
        });
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);
        $response = $controller->editMenu(Request::create('/1/edit', 'POST'), 1);

        self::assertSame(302, $response->getStatusCode());
        self::assertSame('original', $menu->getCode());
        self::assertSame('Original name', $menu->getName());
        self::assertFalse($menu->isBase());
    }

    public function testCopyMenuSubmittedWithDuplicateCodeRendersFormWithError(): void
    {
        $menu = new Menu();
        $menu->setCode('orig');
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);
        $existing = new Menu();
        $existing->setCode('dup');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->with('dup', self::anything())->willReturn($existing);
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn(['code' => 'dup', 'name' => 'Copy']);
        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller, $form);
        $response = $controller->copyMenu(Request::create('/1/copy', 'POST'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testCopyMenuWithPartialQueryRendersPartial(): void
    {
        $menu = new Menu();
        $menu->setCode('orig');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller);
        $response = $controller->copyMenu(Request::create('/1/copy?_partial=1'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testNewItemWithValidParentIdSetsParent(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $parent = new MenuItem();
        $parent->setMenu($menu);
        $this->setId($parent, 10);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(10)->willReturn($parent);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $request  = Request::create('/1/item/new?parent=10');
        $response = $controller->newItem($request, 1);
        self::assertSame(200, $response->getStatusCode());
    }

    /**
     * Covers getAppRoutes() loop: route collection with routes (including path with params and excluded name).
     */
    public function testNewItemWithRouterContainingRoutesBuildsAppRoutes(): void
    {
        $collection = new RouteCollection();
        $collection->add('app_show', new Route('/show/{id}'));
        $collection->add('_internal', new Route('/internal'));
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($collection);
        $router->method('generate')->willReturn('/generated');

        $menu = new Menu();
        $menu->setCode('m');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            router: $router,
            routeNameExcludePatterns: ['#^_#'],
        );
        $this->setControllerContainer($controller);
        $response = $controller->newItem(Request::create('/1/item/new'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testItemMoveUpSuccessSwapsAndRedirects(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $first = new MenuItem();
        $first->setMenu($menu);
        $first->setPosition(0);
        $this->setId($first, 1);
        $second = new MenuItem();
        $second->setMenu($menu);
        $second->setPosition(1);
        $this->setId($second, 2);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(2)->willReturn($second);
        $itemRepo->method('findSiblingsByPosition')->with($second)->willReturn([$first, $second]);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('flush');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());
        $response = $controller->itemMoveUp($this->createPostRequestWithCsrf(), 1, 2);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testItemMoveDownSuccessSwapsAndRedirects(): void
    {
        $menu  = new Menu();
        $first = new MenuItem();
        $first->setMenu($menu);
        $first->setPosition(0);
        $this->setId($first, 1);
        $second = new MenuItem();
        $second->setMenu($menu);
        $second->setPosition(1);
        $this->setId($second, 2);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(1)->willReturn($first);
        $itemRepo->method('findSiblingsByPosition')->with($first)->willReturn([$first, $second]);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('flush');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());
        $response = $controller->itemMoveDown($this->createPostRequestWithCsrf(), 1, 1);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testCopyMenuThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller);

        $this->expectException(NotFoundHttpException::class);
        $controller->copyMenu(Request::create('/999/copy'), 999);
    }

    public function testCopyMenuRendersFormOnGet(): void
    {
        $menu = new Menu();
        $menu->setCode('orig');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller);
        $response = $controller->copyMenu(Request::create('/1/copy'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testCopyMenuSubmittedValidWithNewCodeClonesMenuAndRedirects(): void
    {
        $menu = new Menu();
        $menu->setCode('orig');
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 1);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->with('newcode', self::anything())->willReturn(null);

        $rootItem = new MenuItem();
        $rootItem->setMenu($menu);
        $rootItem->setPosition(0);
        $rootItem->setLabel('Root');
        $this->setId($rootItem, 10);
        $childItem = new MenuItem();
        $childItem->setMenu($menu);
        $childItem->setParent($rootItem);
        $childItem->setPosition(0);
        $childItem->setLabel('Child');
        $this->setId($childItem, 11);
        $rootItem->getChildren()->add($childItem);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([$rootItem, $childItem]);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('persist')->willReturnCallback(static function ($entity): void {
            if ($entity instanceof Menu && $entity->getCode() === 'newcode') {
                $r = new ReflectionProperty(Menu::class, 'id');
                $r->setValue($entity, 99);
            }
        });
        $em->expects(self::atLeast(2))->method('flush');

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn(['code' => 'newcode', 'name' => 'Copy of orig']);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);

        $response = $controller->copyMenu(Request::create('/1/copy', 'POST'), 1);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testNewItemRendersFormOnGet(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $response = $controller->newItem(Request::create('/1/item/new'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testNewItemThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $router   = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $this->expectException(NotFoundHttpException::class);
        $controller->newItem(Request::create('/999/item/new'), 999);
    }

    public function testNewItemSubmittedValidPersistsAndRedirects(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('persist')->with(self::callback(static fn ($e): bool => $e instanceof MenuItem));
        $em->expects(self::exactly(2))->method('flush'); // 2.23: the inner flush (ids for the re-index) + the write unit's own
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, router: $router);
        $this->setControllerContainer($controller, $form);
        $response = $controller->newItem(Request::create('/1/item/new', 'POST'), 1);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testNewItemWithPartialQueryRendersPartial(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $response = $controller->newItem(Request::create('/1/item/new?_partial=1'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditItemRendersFormOnGet(): void
    {
        $menu = new Menu();
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $response = $controller->editItem(Request::create('/1/item/5/edit'), 1, 5);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditItemSubmittedValidFlushesAndRedirects(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::exactly(2))->method('flush'); // 2.23: the inner flush (ids for the re-index) + the write unit's own
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, router: $router);
        $this->setControllerContainer($controller, $form);
        $response = $controller->editItem(Request::create('/1/item/5/edit', 'POST'), 1, 5);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testEditItemFromAStaleFormFlashesAndStoresNothing(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $this->setMenuId($menu, 1);
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $itemRepo->method('storedEditVersion')->willReturn(2); // another admin saved: the form carries 1
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('flush');
        $em->expects(self::once())->method('contains')->with($item)->willReturn(true);
        $em->expects(self::once())->method('detach')->with($item);
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, router: $router);
        $this->setControllerContainer($controller, $form);

        $response = $controller->editItem(Request::create('/1/item/5/edit', 'POST'), 1, 5);

        self::assertSame(302, $response->getStatusCode());
        self::assertFalse($response->headers->has('X-Conflict-Code'), 'a stale form is a domain answer, not a conflict');
    }

    public function testEditItemWithoutTheVersionFieldIsStale(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $this->setMenuId($menu, 1);
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('flush');
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('has')->willReturn(false); // a form rendered before 2.24
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, router: $router);
        $this->setControllerContainer($controller, $form);

        self::assertSame(302, $controller->editItem(Request::create('/1/item/5/edit', 'POST'), 1, 5)->getStatusCode());
    }

    public function testEditMenuFromAStaleFormFlashesAndStoresNothing(): void
    {
        $menu = new Menu();
        $menu->setCode('mine');
        $this->setMenuId($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->willReturn($menu);
        $menuRepo->method('storedEditVersion')->willReturn(4);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('flush');
        $em->method('contains')->willReturn(false);
        $em->expects(self::never())->method('detach');
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form, 3);
        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);

        $response = $controller->editMenu(Request::create('/1/edit', 'POST'), 1);

        self::assertSame(302, $response->getStatusCode());
        self::assertFalse($response->headers->has('X-Conflict-Code'));
    }

    public function testEditMenuThatPassesTheVersionCheckBumpsTheVersion(): void
    {
        $menu = new Menu();
        $menu->setCode('mine');
        $this->setMenuId($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->willReturn($menu);
        $em   = $this->createMock(EntityManagerInterface::class);
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);
        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);

        self::assertSame(302, $controller->editMenu(Request::create('/1/edit', 'POST'), 1)->getStatusCode());
        self::assertSame(2, $menu->getEditVersion());
    }

    public function testNewItemWithASubmitTokenAlreadyUsedCreatesNothing(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $itemRepo->method('submitTokenExists')->with(self::TOKEN)->willReturn(true);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('persist');
        $form       = $this->tokenForm();
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, router: $router);
        $this->setControllerContainer($controller, $form);

        self::assertSame(302, $controller->newItem(Request::create('/1/item/new', 'POST'), 1)->getStatusCode());
    }

    public function testNewItemStoresItsSubmitToken(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $itemRepo->method('submitTokenExists')->willReturn(false);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('persist')->with(self::callback(static fn (MenuItem $item): bool => $item->getSubmitToken() === self::TOKEN));
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, router: $router);
        $this->setControllerContainer($controller, $this->tokenForm());

        self::assertSame(302, $controller->newItem(Request::create('/1/item/new', 'POST'), 1)->getStatusCode());
    }

    public function testNewItemLosingTheTokensUniqueKeyAnswersAsAlreadyCreated(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $itemRepo->method('submitTokenExists')->willReturn(false);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('flush')->willThrowException(StorageErrors::uniqueViolation());
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, router: $router);
        $this->setControllerContainer($controller, $this->tokenForm());

        $response = $controller->newItem(Request::create('/1/item/new', 'POST'), 1);

        self::assertSame(302, $response->getStatusCode());
        self::assertFalse($response->headers->has('X-Conflict-Code'));
    }

    private const TOKEN = 'formtoken0000000000000000000001';

    /**
     * A submitted, valid new-item form carrying a submit token.
     *
     * @return FormInterface<mixed>&MockObject
     */
    private function tokenForm(): FormInterface
    {
        $field = $this->createMock(FormInterface::class);
        $field->method('getData')->willReturn(self::TOKEN);
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('has')->willReturn(true);
        $form->method('get')->willReturn($field);

        return $form;
    }

    public function testEditItemUpdatesTranslationsFromBasicFormWhenSubmittedValidAndSectionFocusBasic(): void
    {
        $menu = new Menu();
        $menu->setCode('m');

        $item = new MenuItem();
        $item->setMenu($menu);
        $item->setTranslations(['en' => 'Old EN', 'es' => 'Old ES']);
        $this->setId($item, 5);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::exactly(2))->method('flush'); // 2.23: the inner flush (ids for the re-index) + the write unit's own

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('has')->willReturnCallback(static fn (string $name): bool => in_array($name, ['basic', MenuType::BASE_VERSION_FIELD], true));

        $fieldEn = $this->createMock(FormInterface::class);
        $fieldEn->method('getData')->willReturn('');

        $fieldEs = $this->createMock(FormInterface::class);
        $fieldEs->method('getData')->willReturn('New ES');

        $basicForm = $this->createMock(FormInterface::class);
        $basicForm->method('has')->willReturnCallback(static fn (string $name): bool => in_array($name, ['label_en', 'label_es'], true));
        $basicForm->method('get')->willReturnCallback(static fn (string $name): MockObject => $name === 'label_en' ? $fieldEn : $fieldEs);

        $versionField = $this->versionField();
        $form->method('get')->willReturnCallback(static fn (string $name): FormInterface => $name === MenuType::BASE_VERSION_FIELD ? $versionField : $basicForm);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            entityManager: $em,
            router: $router,
            locales: ['en', 'es'],
        );
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/1/item/5/edit', 'POST');
        // Top-level `_section`, as posted by templates overridden before 2.12.
        $request->request->set('_section', 'basic');

        $controller->editItem($request, 1, 5);

        // Empty value for EN should unset it; ES should be updated.
        self::assertSame(['es' => 'New ES'], $item->getTranslations());
    }

    public function testEditItemUpdatesTranslationsFromBasicFormWhenLocaleFieldMissing(): void
    {
        $menu = new Menu();
        $menu->setCode('m');

        $item = new MenuItem();
        $item->setMenu($menu);
        $item->setTranslations(['en' => 'Old EN', 'es' => 'Old ES']);
        $this->setId($item, 5);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::exactly(2))->method('flush'); // 2.23: the inner flush (ids for the re-index) + the write unit's own

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('has')->willReturnCallback(static fn (string $name): bool => in_array($name, ['basic', MenuType::BASE_VERSION_FIELD], true));

        $fieldEn = $this->createMock(FormInterface::class);
        $fieldEn->method('getData')->willReturn('New EN');

        $basicForm = $this->createMock(FormInterface::class);
        $basicForm->method('has')->willReturnCallback(static fn (string $name): bool => $name === 'label_en');
        $basicForm->method('get')->willReturnCallback(static fn (string $name): MockObject => $fieldEn);

        $versionField = $this->versionField();
        $form->method('get')->willReturnCallback(static fn (string $name): FormInterface => $name === MenuType::BASE_VERSION_FIELD ? $versionField : $basicForm);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            entityManager: $em,
            router: $router,
            locales: ['en', 'es'],
        );
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/1/item/5/edit', 'POST');
        $request->request->set('menu_item', ['_section' => 'basic']);

        $controller->editItem($request, 1, 5);

        // If `label_es` is missing from the form, controller keeps the existing ES translation.
        self::assertSame(['en' => 'New EN', 'es' => 'Old ES'], $item->getTranslations());
    }

    public function testEditItemWithPartialQueryRendersPartial(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $response = $controller->editItem(Request::create('/1/item/5/edit?_partial=1'), 1, 5);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditItemRedirectsWhenItemBelongsToOtherMenu(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $otherMenu = new Menu();
        $item      = new MenuItem();
        $item->setMenu($otherMenu);
        $this->setId($item, 5);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $controller->editItem(Request::create('/1/item/5/edit'), 1, 5);
    }

    public function testEditItemThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $router   = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $router);
        $this->setControllerContainer($controller);
        $this->expectException(NotFoundHttpException::class);
        $controller->editItem(Request::create('/999/item/1/edit'), 999, 1);
    }

    public function testDeleteItemThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(999)->willReturn(null);
        $itemRepo   = $this->createMock(MenuItemRepository::class);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());
        $this->expectException(NotFoundHttpException::class);
        $controller->deleteItem($this->createPostRequestWithCsrf(), 999, 1);
    }

    public function testDeleteItemRedirectsWhenItemNotFound(): void
    {
        $menu     = new Menu();
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(999)->willReturn(null);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());
        $controller->deleteItem($this->createPostRequestWithCsrf(), 1, 999);
    }

    public function testDeleteItemRemovesAndRedirectsWhenFound(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $item = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('remove')->with($item);
        $em->expects(self::once())->method('flush');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());
        $response = $controller->deleteItem($this->createPostRequestWithCsrf(), 1, 5);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testExportAllReturnsJsonStreamWithAttachmentHeaders(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findAll')->willReturn([]);
        $itemRepo   = $this->createMock(MenuItemRepository::class);
        $em         = $this->createMock(EntityManagerInterface::class);
        $router     = $this->createMock(RouterInterface::class);
        $translator = $this->createMock(TranslatorInterface::class);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            entityManager: $em,
            router: $router,
            translator: $translator,
        );
        $this->setControllerContainer($controller);

        $request  = Request::create('/dashboard/menu/export');
        $response = $controller->exportAll($request);

        self::assertSame('application/json', $response->headers->get('Content-Type'));
        self::assertStringContainsString('attachment', (string) $response->headers->get('Content-Disposition'));
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();
        self::assertIsString($content);
    }

    public function testExportMenuReturnsJsonStreamWithSafeFilename(): void
    {
        $menu = new Menu();
        $menu->setCode('weird code!');
        $ref = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 123);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(123)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTreeForExport')->with($menu)->willReturn([]);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller);

        $request  = Request::create('/dashboard/menu/123/export');
        $response = $controller->exportMenu($request, 123);

        self::assertSame('application/json', $response->headers->get('Content-Type'));
        self::assertStringContainsString('menu-weird_code_-export.json', (string) $response->headers->get('Content-Disposition'));
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();
        self::assertIsString($content);
    }

    public function testIndexAddsMenuIdsWhenMenuIdNotNull(): void
    {
        $menu = new Menu();
        $ref  = new ReflectionProperty(Menu::class, 'id');
        $ref->setValue($menu, 10);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([$menu]);

        $controller = $this->createController(menuRepository: $menuRepo, paginationEnabled: true);
        $this->setControllerContainer($controller);

        $response = $controller->index(Request::create('/'));
        self::assertSame(200, $response->getStatusCode());
    }

    public function testItemMoveUpThrowsWhenCsrfInvalid(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);

        $request = Request::create('/', 'POST');
        $request->request->set('_token', 'bad');

        $this->expectException(AccessDeniedException::class);
        $controller->itemMoveUp($request, 1, 10);
    }

    public function testItemMoveDownThrowsWhenCsrfInvalid(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);

        $request = Request::create('/', 'POST');
        $request->request->set('_token', 'bad');

        $this->expectException(AccessDeniedException::class);
        $controller->itemMoveDown($request, 1, 10);
    }

    public function testDeleteMenuThrowsWhenCsrfInvalid(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);

        $request = Request::create('/', 'POST');
        $request->request->set('_token', 'bad');

        $this->expectException(AccessDeniedException::class);
        $controller->deleteMenu($request, 1);
    }

    public function testDeleteItemThrowsWhenCsrfInvalid(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);

        $request = Request::create('/', 'POST');
        $request->request->set('_token', 'bad');

        $this->expectException(AccessDeniedException::class);
        $controller->deleteItem($request, 1, 5);
    }

    public function testExportMenuThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn(null);

        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller);

        $this->expectException(NotFoundHttpException::class);
        $controller->exportMenu(Request::create('/export'), 123);
    }

    public function testImportRendersPartialWhenFileTooLarge(): void
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'dmb');
        file_put_contents($tmpPath, '12345');
        $uploaded = new UploadedFile($tmpPath, 'menu.json', 'application/json', null, true);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([
            'file'     => $uploaded,
            'strategy' => MenuImporter::STRATEGY_SKIP_EXISTING,
        ]);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id, array $params = [], ?string $domain = null, ?string $locale = null): string => $id);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneByCodeAndContext')->willReturn(null);
        $em           = $this->createMock(EntityManagerInterface::class);
        $itemRepo     = $this->createMock(MenuItemRepository::class);
        $menuImporter = new MenuImporter($itemRepo, $menuRepo, $em);
        $controller   = $this->createController(
            translator: $translator,
            menuImporter: $menuImporter,
            importMaxBytes: 1,
        );
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/dashboard/menu/import', 'POST', ['_modal' => '1']);

        $response = $controller->import($request);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testImportRendersPartialWhenJsonDecodingThrows(): void
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'dmb');
        file_put_contents($tmpPath, '{ invalid json');
        $uploaded = new UploadedFile($tmpPath, 'menu.json', 'application/json', null, true);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([
            'file'     => $uploaded,
            'strategy' => MenuImporter::STRATEGY_SKIP_EXISTING,
        ]);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id, array $params = [], ?string $domain = null, ?string $locale = null): string => $id);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneByCodeAndContext')->willReturn(null);
        $em           = $this->createMock(EntityManagerInterface::class);
        $itemRepo     = $this->createMock(MenuItemRepository::class);
        $menuImporter = new MenuImporter($itemRepo, $menuRepo, $em);
        $controller   = $this->createController(
            translator: $translator,
            menuImporter: $menuImporter,
            importMaxBytes: 1024,
        );
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/dashboard/menu/import', 'POST', ['_modal' => '1']);

        $response = $controller->import($request);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testImportRendersFullWhenDecodedIsNotArray(): void
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'dmb');
        file_put_contents($tmpPath, 'null');
        $uploaded = new UploadedFile($tmpPath, 'menu.json', 'application/json', null, true);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([
            'file'     => $uploaded,
            'strategy' => MenuImporter::STRATEGY_SKIP_EXISTING,
        ]);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id, array $params = [], ?string $domain = null, ?string $locale = null): string => $id);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneByCodeAndContext')->willReturn(null);
        $em           = $this->createMock(EntityManagerInterface::class);
        $itemRepo     = $this->createMock(MenuItemRepository::class);
        $menuImporter = new MenuImporter($itemRepo, $menuRepo, $em);

        $controller = $this->createController(
            translator: $translator,
            menuImporter: $menuImporter,
            importMaxBytes: 1024,
        );
        $this->setControllerContainer($controller, $form);

        $request  = Request::create('/dashboard/menu/import', 'POST', []);
        $response = $controller->import($request);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testImportRendersFullWhenImporterReturnsErrors(): void
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'dmb');
        file_put_contents($tmpPath, '[]');
        $uploaded = new UploadedFile($tmpPath, 'menu.json', 'application/json', null, true);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([
            'file'     => $uploaded,
            'strategy' => MenuImporter::STRATEGY_SKIP_EXISTING,
        ]);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id, array $params = [], ?string $domain = null, ?string $locale = null): string => $id);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneByCodeAndContext')->willReturn(null);
        $em           = $this->createMock(EntityManagerInterface::class);
        $itemRepo     = $this->createMock(MenuItemRepository::class);
        $menuImporter = new MenuImporter($itemRepo, $menuRepo, $em);

        $controller = $this->createController(
            translator: $translator,
            menuImporter: $menuImporter,
            importMaxBytes: 1024,
        );
        $this->setControllerContainer($controller, $form);

        $request  = Request::create('/dashboard/menu/import', 'POST', []);
        $response = $controller->import($request);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testImportRedirectsWhenImporterReturnsNoErrors(): void
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'dmb');
        file_put_contents($tmpPath, '{"menu":{"code":"m","context":null},"items":[]}');
        $uploaded = new UploadedFile($tmpPath, 'menu.json', 'application/json', null, true);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([
            'file'     => $uploaded,
            'strategy' => MenuImporter::STRATEGY_SKIP_EXISTING,
        ]);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id, array $params = [], ?string $domain = null, ?string $locale = null): string => $id);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneByCodeAndContext')->willReturn(null);
        $em           = $this->createMock(EntityManagerInterface::class);
        $itemRepo     = $this->createMock(MenuItemRepository::class);
        $menuImporter = new MenuImporter($itemRepo, $menuRepo, $em);

        $controller = $this->createController(
            translator: $translator,
            menuImporter: $menuImporter,
            importMaxBytes: 1024,
        );
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/dashboard/menu/import', 'POST', []);
        $request->headers->set('Referer', 'http://localhost/');

        $response = $controller->import($request);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testImportRendersWhenFormSubmittedInvalid(): void
    {
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(false);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id, array $params = [], ?string $domain = null, ?string $locale = null): string => $id);

        $controller = $this->createController(translator: $translator);
        $this->setControllerContainer($controller, $form);

        $request  = Request::create('/dashboard/menu/import', 'POST', []);
        $response = $controller->import($request);
        self::assertSame(422, $response->getStatusCode());
    }

    public function testNewItemRendersLiveComponentPartialWhenEnabledAndPartialRequested(): void
    {
        $menu     = new Menu();
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn($menu);

        $controller = $this->createController(menuRepository: $menuRepo, itemFormLiveComponentEnabled: true);
        $this->setControllerContainer($controller);

        $request = Request::create('/dashboard/menu/1/item/new', 'GET', []);
        $request->query->set('_partial', '1');
        $request->setLocale('en');

        $response = $controller->newItem($request, 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testNewItemClearsDividerFieldsOnSave(): void
    {
        $menu     = new Menu();
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn($menu);

        $controller = $this->createController(menuRepository: $menuRepo, itemFormLiveComponentEnabled: false);

        $this->setControllerContainerWithDynamicFormFactory($controller, function (string $type, mixed $data, array $options): FormInterface {
            if ($data instanceof MenuItem) {
                $data->setItemType(MenuItem::ITEM_TYPE_DIVIDER);
                $data->setLabel('X');
                $data->setIcon('i');
                $data->setTranslations(['en' => 'Y']);
            }

            $form = $this->createMock(FormInterface::class);
            $form->method('handleRequest')->willReturnSelf();
            $form->method('isSubmitted')->willReturn(true);
            $form->method('isValid')->willReturn(true);

            return $form;
        });

        $request  = Request::create('/dashboard/menu/1/item/new', 'POST', []);
        $response = $controller->newItem($request, 1);
        self::assertSame(302, $response->getStatusCode());
    }

    public function testEditItemRendersLiveComponentPartialWhenEnabledAndPartialRequested(): void
    {
        $menu = new Menu();
        $item = new MenuItem();
        $item->setMenu($menu);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->willReturn($item);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, itemFormLiveComponentEnabled: true);
        $this->setControllerContainer($controller);

        $request = Request::create('/dashboard/menu/1/item/10/edit', 'GET', []);
        $request->query->set('_partial', '1');
        $request->setLocale('en');

        $response = $controller->editItem($request, 1, 10);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditItemRendersLiveComponentPartialWhenEnabledAndSectionFocusConfig(): void
    {
        $menu = new Menu();
        $item = new MenuItem();
        $item->setMenu($menu);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn($menu);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->willReturn($item);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            itemFormLiveComponentEnabled: true,
        );
        $this->setControllerContainer($controller);

        $request = Request::create('/dashboard/menu/1/item/10/edit', 'GET', []);
        $request->query->set('_partial', '1');
        $request->query->set('section', 'config');
        $request->setLocale('en');

        $response = $controller->editItem($request, 1, 10);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testEditItemClearsDividerFieldsAndResetsParent(): void
    {
        $menu = new Menu();

        $parent = new MenuItem();
        $parent->setMenu($menu);

        $item = new MenuItem();
        $item->setMenu($menu);
        $item->setParent($parent);
        $item->setItemType(MenuItem::ITEM_TYPE_DIVIDER);
        $item->setLabel('X');
        $item->setIcon('i');
        $item->setTranslations(['en' => 'Y']);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->willReturn($item);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/dashboard/menu/1/item/10/edit', 'POST', []);
        $controller->editItem($request, 1, 10);
        self::assertNull($item->getParent());
        self::assertSame('', $item->getLabel());
        self::assertNull($item->getIcon());
        self::assertNull($item->getTranslations());
    }

    public function testEditItemResetsLinkFieldsWhenLinkHasChildren(): void
    {
        $menu = new Menu();

        $item = new MenuItem();
        $item->setMenu($menu);
        $item->setItemType(MenuItem::ITEM_TYPE_LINK);
        $item->setLinkType(MenuItem::LINK_TYPE_ROUTE);
        $item->setRouteName('app_home');
        $item->setRouteParams(['tab' => '1']);
        $item->setExternalUrl('https://example.com');
        $item->getChildren()->add(new MenuItem());

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->willReturn($item);

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/dashboard/menu/1/item/10/edit', 'POST', []);
        $controller->editItem($request, 1, 10);
        self::assertNull($item->getLinkType());
        self::assertNull($item->getRouteName());
        self::assertNull($item->getRouteParams());
        self::assertNull($item->getExternalUrl());
    }

    public function testGetRateLimitKeyUsesUserIdentifierWhenUserIsAvailable(): void
    {
        $controller = $this->createController();

        $user = $this->createMock(UserInterface::class);
        $user->method('getUserIdentifier')->willReturn('user-1');

        $token = $this->createMock(TokenInterface::class);
        $token->method('getUser')->willReturn($user);

        $tokenStorage = $this->createMock(TokenStorageInterface::class);
        $tokenStorage->method('getToken')->willReturn($token);

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        $formFactory = $this->createMock(FormFactoryInterface::class);
        $formFactory->method('create')->willReturn($this->createDefaultFormStub());

        $session = new Session();
        $twig    = $this->createMock(Environment::class);
        $twig->method('render')->willReturn('<html></html>');

        $requestStack = new RequestStack();
        $request      = Request::create('/');
        $request->setSession($session);
        $requestStack->push($request);

        $csrfManager = $this->createMock(CsrfTokenManagerInterface::class);
        $csrfManager->method('isTokenValid')->willReturnCallback(static fn (CsrfToken $token): bool => $token->getValue() === 'test-csrf-token');

        $container = new class($router, $formFactory, $session, $twig, $requestStack, $csrfManager, $tokenStorage) implements ContainerInterface {
            public function __construct(
                private readonly RouterInterface $router,
                private readonly FormFactoryInterface $formFactory,
                private readonly Session $session,
                private readonly Environment $twig,
                private readonly RequestStack $requestStack,
                private readonly CsrfTokenManagerInterface $csrfTokenManager,
                private readonly TokenStorageInterface $tokenStorage,
            ) {
            }

            public function get(string $id): mixed
            {
                return match ($id) {
                    'router'                      => $this->router,
                    'form.factory'                => $this->formFactory,
                    'session'                     => $this->session,
                    'twig'                        => $this->twig,
                    'request_stack'               => $this->requestStack,
                    'security.csrf.token_manager' => $this->csrfTokenManager,
                    'security.token_storage'      => $this->tokenStorage,
                    default                       => throw new ServiceNotFoundException($id),
                };
            }

            public function has(string $id): bool
            {
                return in_array($id, ['router', 'form.factory', 'session', 'twig', 'request_stack', 'security.csrf.token_manager', 'security.token_storage'], true);
            }
        };

        $controller->setContainer($container);

        $key = $this->invokePrivate($controller, 'getRateLimitKey', [$request]);
        self::assertSame('user:user-1', $key);
    }

    public function testRedirectToRefererOrRedirectsSameOriginWithFragment(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);

        $request = Request::create('http://example.com/somewhere', 'GET');
        $request->headers->set('Referer', 'http://example.com/target#old');

        $redirect = $this->invokePrivate(
            $controller,
            'redirectToRefererOr',
            [$request, DashboardRoutes::ROUTE_INDEX, [], 'manual'],
        );

        self::assertInstanceOf(RedirectResponse::class, $redirect);
        self::assertSame('http://example.com/target#manual', $redirect->getTargetUrl());
    }

    public function testRedirectToRefererOrFallsBackToRouteWhenCrossOrigin(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);

        $request = Request::create('http://example.com/somewhere', 'GET');
        $request->headers->set('Referer', 'http://evil.example/target');

        $redirect = $this->invokePrivate(
            $controller,
            'redirectToRefererOr',
            [$request, DashboardRoutes::ROUTE_INDEX, [], 'frag'],
        );

        self::assertInstanceOf(RedirectResponse::class, $redirect);
        self::assertStringContainsString('/generated', $redirect->getTargetUrl());
    }

    public function testGetRateLimitKeyFallsBackToIpWhenNoUserAvailable(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);

        $request = Request::create('/', 'GET', [], [], [], ['REMOTE_ADDR' => '10.0.0.7']);
        $key     = $this->invokePrivate($controller, 'getRateLimitKey', [$request]);

        self::assertSame('ip:10.0.0.7', $key);
    }

    public function testOrderItemsByTreeForDisplaySortsAndFlattensHierarchy(): void
    {
        $rootB = new MenuItem();
        $rootB->setLabel('B');
        $rootB->setPosition(1);
        $this->setId($rootB, 2);

        $rootA = new MenuItem();
        $rootA->setLabel('A');
        $rootA->setPosition(1);
        $this->setId($rootA, 1);

        $child = new MenuItem();
        $child->setLabel('A-child');
        $child->setParent($rootA);
        $child->setPosition(0);
        $this->setId($child, 3);

        $controller = $this->createController();
        $ordered    = $this->invokePrivate($controller, 'orderItemsByTreeForDisplay', [[$rootB, $child, $rootA]]);

        self::assertSame([$rootA, $child, $rootB], $ordered);
    }

    public function testReindexSiblingPositionsIfNeededReturnsFalseWhenNoSiblings(): void
    {
        $menu     = new Menu();
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->expects(self::once())->method('findSiblingsByPosition')->willReturn([]);

        $controller = $this->createController(menuItemRepository: $itemRepo);
        $changed    = $this->invokePrivate($controller, 'reindexSiblingPositionsIfNeeded', [$menu, null]);

        self::assertFalse($changed);
    }

    public function testReindexSiblingPositionsIfNeededReturnsFalseWhenAlreadyUnique(): void
    {
        $menu = new Menu();
        $a    = new MenuItem();
        $a->setMenu($menu);
        $a->setPosition(0);
        $b = new MenuItem();
        $b->setMenu($menu);
        $b->setPosition(1);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->expects(self::once())->method('findSiblingsByPosition')->willReturn([$a, $b]);

        $controller = $this->createController(menuItemRepository: $itemRepo);
        $changed    = $this->invokePrivate($controller, 'reindexSiblingPositionsIfNeeded', [$menu, null]);

        self::assertFalse($changed);
        self::assertSame(0, $a->getPosition());
        self::assertSame(1, $b->getPosition());
    }

    public function testReindexSiblingPositionsIfNeededReturnsTrueWhenDuplicatesExist(): void
    {
        $menu = new Menu();
        $a    = new MenuItem();
        $a->setMenu($menu);
        $a->setPosition(0);
        $b = new MenuItem();
        $b->setMenu($menu);
        $b->setPosition(0);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->expects(self::once())->method('findSiblingsByPosition')->willReturn([$a, $b]);

        $controller = $this->createController(menuItemRepository: $itemRepo);
        $changed    = $this->invokePrivate($controller, 'reindexSiblingPositionsIfNeeded', [$menu, null]);

        self::assertTrue($changed);
        self::assertSame(0, $a->getPosition());
        self::assertSame(1, $b->getPosition());
    }

    public function testCloneMenuWithItemsCopiesItemsAndParentRelationsUsingExportRepository(): void
    {
        $source = new Menu();
        $source->setCode('source');
        $source->setName('Source');

        $root = new MenuItem();
        $root->setMenu($source);
        $root->setLabel('Root');
        $this->setId($root, 10);

        $child = new MenuItem();
        $child->setMenu($source);
        $child->setParent($root);
        $child->setLabel('Child');
        $this->setId($child, 11);

        $persistedItems = [];
        $em             = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::atLeast(3))
            ->method('persist')
            ->willReturnCallback(static function (object $entity) use (&$persistedItems): void {
                if ($entity instanceof MenuItem) {
                    $persistedItems[] = $entity;
                }
            });
        $em->expects(self::exactly(2))->method('flush');

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->expects(self::once())
            ->method('findAllForMenuOrderedByTreeForExport')
            ->with($source)
            ->willReturn([$root, $child]);

        $controller = $this->createController(menuItemRepository: $itemRepo, entityManager: $em);
        $copy       = $this->invokePrivate($controller, 'cloneMenuWithItems', [$em, $source, 'copied', 'Copied']);

        self::assertInstanceOf(Menu::class, $copy);
        self::assertCount(2, $persistedItems);
        self::assertNull($persistedItems[0]->getParent());
        self::assertSame($persistedItems[0], $persistedItems[1]->getParent());
    }

    public function testCloneMenuWithItemsSkipsSecondPassWhenSourceIdMissing(): void
    {
        $source = new Menu();
        $source->setCode('source');

        $itemWithoutId = new MenuItem();
        $itemWithoutId->setMenu($source);
        $itemWithoutId->setLabel('No id');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::atLeastOnce())->method('persist');
        $em->expects(self::exactly(2))->method('flush');

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->expects(self::once())
            ->method('findAllForMenuOrderedByTreeForExport')
            ->with($source)
            ->willReturn([$itemWithoutId]);

        $controller = $this->createController(menuItemRepository: $itemRepo, entityManager: $em);
        $copy       = $this->invokePrivate($controller, 'cloneMenuWithItems', [$em, $source, 'copied', 'Copied']);

        self::assertInstanceOf(Menu::class, $copy);
    }

    public function testOrderItemsByTreeForDisplayUsesPositionComparisonWhenDifferent(): void
    {
        $a = new MenuItem();
        $a->setPosition(5);
        $this->setId($a, 1);

        $b = new MenuItem();
        $b->setPosition(1);
        $this->setId($b, 2);

        $controller = $this->createController();
        $ordered    = $this->invokePrivate($controller, 'orderItemsByTreeForDisplay', [[$a, $b]]);

        self::assertSame([$b, $a], $ordered);
    }

    public function testNewItemSubmittedValidFlushesTwiceWhenReindexChangesPositions(): void
    {
        $menu = new Menu();
        $menu->setCode('m');

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);

        $s1 = new MenuItem();
        $s1->setMenu($menu);
        $s1->setPosition(0);
        $s2 = new MenuItem();
        $s2->setMenu($menu);
        $s2->setPosition(0);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $itemRepo->method('findMaxPositionForParent')->willReturn(3);
        $itemRepo->method('findSiblingsByPosition')->willReturn([$s1, $s2]);

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())->method('persist')->with(self::isInstanceOf(MenuItem::class));
        $em->expects(self::exactly(2))->method('flush');

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            entityManager: $em,
            router: $router,
        );
        $this->setControllerContainer($controller, $form);

        $controller->newItem(Request::create('/1/item/new', 'POST'), 1);
    }

    public function testEditItemConfigWithParentChangeReindexesOldAndNewParentsAndFlushesTwice(): void
    {
        $menu = new Menu();
        $menu->setCode('m');

        $oldParent = new MenuItem();
        $oldParent->setMenu($menu);
        $this->setId($oldParent, 1);

        $newParent = new MenuItem();
        $newParent->setMenu($menu);
        $this->setId($newParent, 2);

        $item = new MenuItem();
        $item->setMenu($menu);
        $item->setParent($oldParent);
        $this->setId($item, 10);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);

        $uniqueA = new MenuItem();
        $uniqueA->setMenu($menu);
        $uniqueA->setPosition(0);
        $uniqueB = new MenuItem();
        $uniqueB->setMenu($menu);
        $uniqueB->setPosition(1);
        $dupA = new MenuItem();
        $dupA->setMenu($menu);
        $dupA->setPosition(0);
        $dupB = new MenuItem();
        $dupB->setMenu($menu);
        $dupB->setPosition(0);

        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->with(10)->willReturn($item);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);
        $itemRepo->method('findMaxPositionForParent')->with($menu, $newParent)->willReturn(5);
        $itemRepo->method('findSiblingsByPosition')
            ->willReturnOnConsecutiveCalls([$uniqueA, $uniqueB], [$dupA, $dupB]);

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        $em = $this->createMock(EntityManagerInterface::class);
        // once after save + once after changed reindex
        $em->expects(self::exactly(2))->method('flush');

        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnCallback(static function () use ($item, $newParent, $form): FormInterface {
            $item->setParent($newParent);

            return $form;
        });
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);

        $controller = $this->createController(
            menuRepository: $menuRepo,
            menuItemRepository: $itemRepo,
            entityManager: $em,
            router: $router,
            locales: ['en'],
        );
        $this->setControllerContainer($controller, $form);

        $request = Request::create('/1/item/10/edit', 'POST');
        $request->request->set('menu_item', ['_section' => 'config']);

        $controller->editItem($request, 1, 10);
        self::assertSame(6, $item->getPosition());
    }

    public function testIndexSkipsDeleteFormsForBaseMenusAndMenusWithoutId(): void
    {
        $base = new Menu();
        $base->setCode('base');
        $base->setBase(true);
        $this->setId($base, 1);
        $unsaved = new Menu();
        $unsaved->setCode('unsaved');
        $regular = new Menu();
        $regular->setCode('regular');
        $this->setId($regular, 2);

        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('countForDashboard')->willReturn(3);
        $menuRepo->method('findForDashboard')->willReturn([$base, $unsaved, $regular]);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('countForMenus')->willReturn([1 => 0, 2 => 0]);
        $controller  = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $deleteForms = 0;
        $this->setControllerContainerWithDynamicFormFactory($controller, function (string $type) use (&$deleteForms): FormInterface {
            if ($type === DashboardActionType::class) {
                ++$deleteForms;
            }

            return $this->createDefaultFormStub();
        });

        $response = $controller->index(Request::create('/'));

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(1, $deleteForms, 'only the regular, saved menu gets a delete form');
    }

    public function testShowBuildsMoveAndDeleteFormsForSiblingsOnly(): void
    {
        $menu = new Menu();
        $menu->setCode('nav');
        $first = new MenuItem();
        $first->setLabel('First');
        $this->setId($first, 11);
        $second = new MenuItem();
        $second->setLabel('Second');
        $this->setId($second, 12);
        $third = new MenuItem();
        $third->setLabel('Third');
        $this->setId($third, 13);
        $unsaved = new MenuItem();
        $unsaved->setLabel('Unsaved');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([$first, $second, $third, $unsaved]);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $actions    = [];
        $this->setControllerContainerWithDynamicFormFactory($controller, function (string $type, mixed $data = null, array $options = []) use (&$actions): FormInterface {
            if ($type === DashboardActionType::class) {
                $actions[] = $options['csrf_token_id'] ?? null;
            }

            return $this->createDefaultFormStub();
        });

        $response = $controller->show(1, Request::create('/'));

        self::assertSame(200, $response->getStatusCode());
        self::assertContains('item_move_down_11', $actions);
        self::assertContains('item_move_up_13', $actions);
        self::assertNotContains('item_move_up_11', $actions, 'the first item has no previous sibling');
        self::assertNotContains('item_move_down_13', $actions, 'the last item has no next sibling');
        self::assertContains('delete_item_12', $actions);
    }

    public function testItemsReindexPositionsReportsTheChangeOrThatNothingChanged(): void
    {
        $menu = new Menu();
        $menu->setCode('nav');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('reindexPositionsWithStep')->with($menu, 100)->willReturnOnConsecutiveCalls(3, 0);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::exactly(2))->method('flush');
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        self::assertSame(302, $controller->itemsReindexPositions($this->createPostRequestWithCsrf(), 1)->getStatusCode());
        self::assertSame(302, $controller->itemsReindexPositions($this->createPostRequestWithCsrf(), 1)->getStatusCode());
    }

    public function testItemsReindexPositionsThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn(null);
        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $this->expectException(NotFoundHttpException::class);
        $controller->itemsReindexPositions($this->createPostRequestWithCsrf(), 9);
    }

    public function testItemsCheckParentCyclesReportsAnOkOrTheLoop(): void
    {
        $menu = new Menu();
        $menu->setCode('nav');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findFirstParentIdCycleChain')->with($menu)->willReturnOnConsecutiveCalls(null, [4, 5], []);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        foreach ([1, 2, 3] as $ignored) {
            self::assertSame(302, $controller->itemsCheckParentCycles($this->createPostRequestWithCsrf(), 1)->getStatusCode());
        }
    }

    public function testItemsCheckParentCyclesThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn(null);
        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $this->expectException(NotFoundHttpException::class);
        $controller->itemsCheckParentCycles($this->createPostRequestWithCsrf(), 9);
    }

    public function testShowItemsReorderThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn(null);
        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller);

        $this->expectException(NotFoundHttpException::class);
        $controller->showItemsReorder(9);
    }

    /**
     * @return array{MenuRepository&MockObject, MenuItemRepository&MockObject, Menu}
     */
    private function menuWithRepositories(): array
    {
        $menu = new Menu();
        $menu->setCode('nav');
        $this->setId($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('countForDashboard')->willReturn(0);
        $menuRepo->method('findForDashboard')->willReturn([]);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([]);

        return [$menuRepo, $itemRepo, $menu];
    }

    private function routerWithRoutes(): RouterInterface
    {
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        return $router;
    }

    public function testDialogRequestsRenderTheFragmentsOfEveryForm(): void
    {
        [$menuRepo, $itemRepo, $menu] = $this->menuWithRepositories();
        $item                         = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $this->routerWithRoutes());

        /** @var ArrayObject<int, string> $templates */
        $templates = new ArrayObject();
        $twig      = $this->createMock(Environment::class);
        $twig->method('render')->willReturnCallback(static function (string $template) use ($templates): string {
            $templates->append($template);

            return '<p>' . $template . '</p>';
        });
        $this->setControllerContainer($controller, twig: $twig);
        $dialog = static function (string $uri): Request {
            $request = Request::create($uri);
            $request->headers->set(RemoteDialog::REQUEST_HEADER, '1');

            return $request;
        };

        // The UiKit remote dialog header selects the fragment; the same URL without it answers the full page.
        foreach ([
            ['menu_form_partial', $controller->newMenu(...), '/menu/new'],
            ['menu_form_partial', static fn (Request $r): Response => $controller->editMenu($r, 1), '/1/edit'],
            ['copy_menu_partial', static fn (Request $r): Response => $controller->copyMenu($r, 1), '/1/copy'],
            ['item_form_partial', static fn (Request $r): Response => $controller->newItem($r, 1), '/1/item/new'],
            ['item_form_partial', static fn (Request $r): Response => $controller->editItem($r, 1, 5), '/1/item/5/edit'],
            ['import_partial', $controller->import(...), '/import'],
        ] as [$fragment, $call, $uri]) {
            $templates->exchangeArray([]);
            $response = $call($dialog($uri));
            self::assertSame(200, $response->getStatusCode());
            self::assertSame([DashboardWebUi::TEMPLATES[$fragment]], $templates->getArrayCopy(), $uri . ' with the header');
            self::assertContains(RemoteDialog::REQUEST_HEADER, $response->getVary(), 'Vary keeps the fragment and the page apart.');

            $templates->exchangeArray([]);
            $page = $call(Request::create($uri));
            self::assertSame(200, $page->getStatusCode());
            self::assertNotSame([DashboardWebUi::TEMPLATES[$fragment]], $templates->getArrayCopy(), $uri . ' without the header');
            self::assertContains(RemoteDialog::REQUEST_HEADER, $page->getVary());
        }

        // A POST never answers the fragment because of the header (it is not a security signal).
        $templates->exchangeArray([]);
        $post = Request::create('/menu/new', 'POST');
        $post->headers->set(RemoteDialog::REQUEST_HEADER, '1');
        $controller->newMenu($post);
        self::assertNotContains(DashboardWebUi::TEMPLATES['menu_form_partial'], $templates->getArrayCopy());
    }

    #[IgnoreDeprecations]
    public function testTheModalQueryParameterIsADeprecatedAliasOfTheDialogHeader(): void
    {
        [$menuRepo, $itemRepo, $menu] = $this->menuWithRepositories();
        $controller                   = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $this->routerWithRoutes());
        /** @var ArrayObject<int, string> $templates */
        $templates = new ArrayObject();
        $twig      = $this->createMock(Environment::class);
        $twig->method('render')->willReturnCallback(static function (string $template) use ($templates): string {
            $templates->append($template);

            return '';
        });
        $this->setControllerContainer($controller, twig: $twig);

        $this->expectUserDeprecationMessageMatches('/"\?_modal=1" query parameter is deprecated, send the "X-Nowo-Dialog: 1" request header/');
        self::assertSame(200, $controller->copyMenu(Request::create('/1/copy?_modal=1'), 1)->getStatusCode());
        self::assertSame([DashboardWebUi::TEMPLATES['copy_menu_partial']], $templates->getArrayCopy());
    }

    public function testTheLiveComponentFormIsUsedForTheConfigSectionOfAnEditedItem(): void
    {
        [$menuRepo, $itemRepo, $menu] = $this->menuWithRepositories();
        $item                         = new MenuItem();
        $item->setMenu($menu);
        $this->setId($item, 5);
        $itemRepo->method('find')->with(5)->willReturn($item);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, router: $this->routerWithRoutes(), itemFormLiveComponentEnabled: true);
        $this->setControllerContainer($controller);

        $fragment = Request::create('/1/item/5/edit?section=config');
        $fragment->headers->set(RemoteDialog::REQUEST_HEADER, '1');
        self::assertSame(200, $controller->editItem($fragment, 1, 5)->getStatusCode(), 'the dialog fragment');
        self::assertSame(200, $controller->editItem(Request::create('/1/item/5/edit?section=config'), 1, 5)->getStatusCode(), 'the full page');
    }

    public function testShowItemsReorderBuildsTheTreeOfNestedItems(): void
    {
        [$menuRepo, , $menu] = $this->menuWithRepositories();
        $root                = new MenuItem();
        $root->setMenu($menu);
        $root->setPosition(2);
        $this->setId($root, 1);
        $first = new MenuItem();
        $first->setMenu($menu);
        $first->setParent($root);
        $first->setPosition(5);
        $this->setId($first, 2);
        $second = new MenuItem();
        $second->setMenu($menu);
        $second->setParent($root);
        $second->setPosition(5);
        $this->setId($second, 3);
        $unsaved = new MenuItem();
        $unsaved->setMenu($menu);
        $unsaved->setPosition(9);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('findAllForMenuOrderedByTree')->willReturn([$second, $first, $root, $unsaved]);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo);
        $this->setControllerContainer($controller);

        self::assertSame(200, $controller->showItemsReorder(1)->getStatusCode());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function reorderPayloads(): iterable
    {
        yield 'invalid JSON' => ['{nope', 'dashboard.reorder_tree_invalid_json'];
        yield 'an object instead of a list' => ['{"a":1}', 'dashboard.reorder_tree_invalid_payload'];
        yield 'a scalar node' => ['[1]', 'dashboard.reorder_tree_invalid_payload'];
        yield 'a node without a valid id' => ['[{"id":0}]', 'dashboard.reorder_tree_invalid_payload'];
    }

    #[DataProvider('reorderPayloads')]
    public function testItemsReorderTreeRefusesAMalformedPayload(string $tree, string $flash): void
    {
        [$menuRepo, $itemRepo] = $this->menuWithRepositories();
        $itemRepo->expects(self::never())->method('applyTreeLayout');
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id): string => $id);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, translator: $translator);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub(['tree' => $tree]));

        self::assertSame(302, $controller->itemsReorderTree($this->createPostRequestWithCsrf(), 1)->getStatusCode());
        $session = (new ReflectionProperty($controller, 'container'))->getValue($controller)->get('request_stack')->getCurrentRequest()->getSession();
        self::assertContains($flash, $session->getFlashBag()->peek('error'));
    }

    public function testItemsReorderTreeKeepsParentAndPositionAndReportsLayoutErrors(): void
    {
        [$menuRepo, $itemRepo, $menu] = $this->menuWithRepositories();
        $call                         = 0;
        $itemRepo->method('applyTreeLayout')->willReturnCallback(static function (Menu $m, array $nodes) use (&$call): void {
            ++$call;
            if ($call === 1) {
                self::assertSame([
                    ['id' => 3, 'parent_id' => null, 'position' => 0],
                    ['id' => 4, 'parent_id' => 3, 'position' => 7],
                ], $nodes);
            } elseif ($call === 2) {
                throw new InvalidArgumentException(MenuItemRepository::TREE_LAYOUT_SECTION_MUST_BE_ROOT);
            } else {
                throw new InvalidArgumentException('anything else');
            }
        });
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id): string => $id);
        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, translator: $translator);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub(['tree' => '[{"id":3,"parent_id":"","position":"x"},{"id":"4","parent_id":"3","position":7}]']));

        foreach ([1, 2, 3] as $ignored) {
            self::assertSame(302, $controller->itemsReorderTree($this->createPostRequestWithCsrf(), 1)->getStatusCode());
        }
        self::assertNotNull($menu->getId());
    }

    public function testItemsReorderTreeThrowsWhenMenuNotFound(): void
    {
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->willReturn(null);
        $controller = $this->createController(menuRepository: $menuRepo);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub(['tree' => '[]']));

        $this->expectException(NotFoundHttpException::class);
        $controller->itemsReorderTree($this->createPostRequestWithCsrf(), 9);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function importPayloads(): iterable
    {
        yield 'a list' => ['[1,2]', 'dashboard.import_format_invalid_root_array'];
        yield 'an unknown object' => ['{"x":1}', 'dashboard.import_format_expected'];
    }

    #[DataProvider('importPayloads')]
    public function testImportRefusesAPayloadOfTheWrongFormat(string $json, string $flash): void
    {
        $controller = $this->importController($json);

        self::assertSame(302, $controller->import(Request::create('/import', 'POST'))->getStatusCode());
        self::assertContains($flash, $this->flashes($controller, 'error'));
    }

    public function testImportRunsTheReplaceStrategyAndFlashesTheImporterErrors(): void
    {
        $controller = $this->importController('{"menus":[{"menu":{},"items":[]}]}', MenuImporter::STRATEGY_REPLACE);

        self::assertSame(302, $controller->import(Request::create('/import', 'POST'))->getStatusCode());
        self::assertNotEmpty($this->flashes($controller, 'error'));
    }

    public function testImportReportsTheCountsOnSuccess(): void
    {
        $controller = $this->importController('{"menus":[]}');

        self::assertSame(302, $controller->import(Request::create('/import', 'POST'))->getStatusCode());
        self::assertContains('dashboard.import_done', $this->flashes($controller, 'success'));
    }

    public function testImportWithoutAFileJustRedirectsAndAnInvalidFormShowsItAgain(): void
    {
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn([]);
        $form->method('createView')->willReturn($this->createFormViewStub());
        $controller = $this->createController();
        $this->setControllerContainer($controller, $form);
        self::assertSame(302, $controller->import(Request::create('/import', 'POST'))->getStatusCode());

        $invalid = $this->createMock(FormInterface::class);
        $invalid->method('handleRequest')->willReturnSelf();
        $invalid->method('isSubmitted')->willReturn(true);
        $invalid->method('isValid')->willReturn(false);
        $invalid->method('createView')->willReturn($this->createFormViewStub());
        $controller = $this->createController();
        $this->setControllerContainer($controller, $invalid);
        self::assertSame(422, $controller->import(Request::create('/import', 'POST'))->getStatusCode());
    }

    private function importController(string $json, string $strategy = MenuImporter::STRATEGY_SKIP_EXISTING): MenuDashboardController
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'dmb');
        file_put_contents($tmpPath, $json);
        $form       = $this->createSubmittedValidFormStub(['file' => new UploadedFile($tmpPath, 'menu.json', 'application/json', null, true), 'strategy' => $strategy]);
        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')->willReturnCallback(static fn (string $id): string => $id);
        $importer   = new MenuImporter($this->createMock(MenuItemRepository::class), $this->createMock(MenuRepository::class), $this->createMock(EntityManagerInterface::class));
        $controller = $this->createController(translator: $translator, menuImporter: $importer);
        $this->setControllerContainer($controller, $form);

        return $controller;
    }

    /**
     * @return list<string>
     */
    private function flashes(MenuDashboardController $controller, string $type): array
    {
        $container = (new ReflectionProperty($controller, 'container'))->getValue($controller);

        return $container->get('request_stack')->getCurrentRequest()->getSession()->getFlashBag()->peek($type);
    }

    public function testRedirectToRefererOrHonoursOnlyASameHostReferer(): void
    {
        $controller = $this->createController();
        $this->setControllerContainer($controller);
        $redirect = static fn (string $referer, ?string $fragment = null): RedirectResponse => (new ReflectionMethod($controller, 'redirectToRefererOr'))->invoke(
            $controller,
            (static function () use ($referer): Request {
                $request = Request::create('http://localhost/dashboard/menu/1');
                $request->headers->set('Referer', $referer);

                return $request;
            })(),
            DashboardRoutes::ROUTE_INDEX,
            [],
            $fragment,
        );

        self::assertSame('http://localhost/menus?page=2', $redirect('http://localhost/menus?page=2')->getTargetUrl());
        self::assertSame('http://localhost/menus#items', $redirect('http://localhost/menus#old', 'items')->getTargetUrl(), 'the fragment of the referer is replaced');
        self::assertSame('http://localhost/menus', $redirect('http://localhost/menus#old', '')->getTargetUrl(), 'without a fragment the referer loses its own');
        self::assertSame('/generated', $redirect('http://evil.example/steal')->getTargetUrl(), 'a foreign referer is ignored');
        self::assertSame('/generated', $redirect('/relative-without-host')->getTargetUrl());
        self::assertSame('/generated', $redirect('', 'items')->getTargetUrl(), 'no referer: the route, with the fragment as a parameter');
    }

    public function testNewMenuConcurrentDuplicateAnswersTheFormError(): void
    {
        $menu = new Menu();
        $menu->setCode('dup');
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneByCodeAndContext')->willReturn(null);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('flush')->willThrowException(StorageErrors::uniqueViolation());
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn($menu);
        $form->expects(self::once())->method('addError')->willReturnSelf();

        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);

        $response = $controller->newMenu(Request::create('/menu/new', 'POST'));
        self::assertFalse($response->headers->has('X-Conflict-Code'));
        self::assertNotSame(302, $response->getStatusCode());
    }

    public function testEditMenuConcurrentDuplicateAnswersTheFormError(): void
    {
        $menu = new Menu();
        $menu->setCode('mine');
        $this->setMenuId($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->willReturn($menu);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('flush')->willThrowException(StorageErrors::uniqueViolation());
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $this->withBaseVersion($form);
        $form->expects(self::once())->method('addError')->willReturnSelf();

        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);

        $response = $controller->editMenu(Request::create('/1/edit', 'POST'), 1);
        self::assertNotSame(302, $response->getStatusCode());
    }

    public function testCopyMenuConcurrentDuplicateShowsTheFlashAndTheForm(): void
    {
        $menu = new Menu();
        $menu->setCode('orig');
        $this->setMenuId($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('findOneByCodeAndContext')->willReturn(null);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('flush')->willThrowException(StorageErrors::uniqueViolation());
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn(['code' => 'taken', 'name' => '']);

        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $form);

        $response = $controller->copyMenu(Request::create('/1/copy', 'POST'), 1);
        self::assertSame(200, $response->getStatusCode());
    }

    public function testALockConflictOnADashboardWriteAnswers409WithConflict001(): void
    {
        $menu = new Menu();
        $menu->setCode('del');
        $this->setMenuId($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('flush')->willThrowException(StorageErrors::deadlock());

        $controller = $this->createController(menuRepository: $menuRepo, entityManager: $em);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        try {
            $controller->deleteMenu($this->createPostRequestWithCsrf(), 1);
            self::fail('A deadlock must answer the conflict.');
        } catch (HttpException $answer) {
            self::assertSame(409, $answer->getStatusCode());
            self::assertSame(['X-Conflict-Code' => 'CONFLICT_001', 'Retry-After' => '1'], $answer->getHeaders());
        }
    }

    public function testALockConflictDuringAnImportAnswers409(): void
    {
        $importer = new MenuImporter($this->createMock(MenuItemRepository::class), $this->createMock(MenuRepository::class), $this->failingFlushManager());
        $form     = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $file = $this->createMock(UploadedFile::class);
        $file->method('getSize')->willReturn(10);
        $file->method('getContent')->willReturn('{"menu":{"code":"x"},"items":[]}');
        $form->method('getData')->willReturn(['file' => $file, 'strategy' => MenuImporter::STRATEGY_SKIP_EXISTING]);

        $controller = $this->createController(menuImporter: $importer);
        $this->setControllerContainer($controller, $form);

        $this->expectException(HttpException::class);
        $controller->import(Request::create('/import', 'POST'));
    }

    public function testAMenuDeletedMeanwhileAnswersNotFoundForAnItemWrite(): void
    {
        $menu = new Menu();
        $menu->setCode('m');
        $this->setMenuId($menu, 1);
        $item = new MenuItem();
        $item->setMenu($menu);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $menuRepo->method('lockForWrite')->willReturn(false);
        $itemRepo = $this->createMock(MenuItemRepository::class);
        $itemRepo->method('find')->willReturn($item);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('remove');

        $controller = $this->createController(menuRepository: $menuRepo, menuItemRepository: $itemRepo, entityManager: $em, menuLock: false);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        $this->expectException(NotFoundHttpException::class);
        $controller->deleteItem($this->createPostRequestWithCsrf(), 1, 5);
    }

    public function testInjectedUnitAndConflictAnswerAreUsed(): void
    {
        $menu = new Menu();
        $menu->setCode('del');
        $this->setMenuId($menu, 1);
        $menuRepo = $this->createMock(MenuRepository::class);
        $menuRepo->method('findOneById')->with(1)->willReturn($menu);
        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('flush')->willThrowException(StorageErrors::deadlock());
        $itemRepo   = $this->createMock(MenuItemRepository::class);
        $controller = new MenuDashboardController(
            $menuRepo,
            $itemRepo,
            $em,
            $this->createMock(RouterInterface::class),
            $this->createMock(TranslatorInterface::class),
            new MenuExporter($menuRepo, $itemRepo),
            new MenuImporter($itemRepo, $menuRepo, $em),
            [],
            [],
            true,
            20,
            [],
            null,
            null,
            2_097_152,
            100,
            new ImportExportRateLimiter(null, 0, 60, new MockClock()),
            transaction: new DashboardMenuTransaction($em),
            conflictAnswer: new DashboardMenuConflictAnswer(new ConflictResponsePolicy(503, 4)),
        );
        $menuRepo->method('lockForWrite')->willReturn(true);
        $this->setControllerContainer($controller, $this->createSubmittedValidFormStub());

        try {
            $controller->deleteMenu($this->createPostRequestWithCsrf(), 1);
            self::fail('A deadlock must answer the conflict.');
        } catch (HttpException $answer) {
            self::assertSame(503, $answer->getStatusCode());
            self::assertSame('4', $answer->getHeaders()['Retry-After']);
        }
    }

    private function failingFlushManager(): EntityManagerInterface
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $em->method('flush')->willThrowException(StorageErrors::lockWaitTimeout());

        return $em;
    }

    private function setMenuId(Menu $menu, int $id): void
    {
        (new ReflectionProperty(Menu::class, 'id'))->setValue($menu, $id);
    }

    /**
     * The hidden `_base_version` field of an edit form: the version the form was built from (2.24).
     *
     * @return FormInterface<mixed>
     */
    private function versionField(?int $version = 1): FormInterface
    {
        $field = $this->createMock(FormInterface::class);
        $field->method('getData')->willReturn($version === null ? null : (string) $version);

        return $field;
    }

    /**
     * Makes a form mock carry the `_base_version` field.
     *
     * @param FormInterface<mixed>&MockObject $form
     */
    private function withBaseVersion(MockObject $form, ?int $version = 1): void
    {
        $form->method('has')->willReturn(true);
        $form->method('get')->willReturn($this->versionField($version));
    }

    /**
     * @param list<string> $routeNameExcludePatterns
     * @param list<string> $locales
     * @param array<string, string> $modalSizes
     */
    private function createController(
        ?MenuRepository $menuRepository = null,
        ?MenuItemRepository $menuItemRepository = null,
        ?EntityManagerInterface $entityManager = null,
        ?RouterInterface $router = null,
        ?TranslatorInterface $translator = null,
        ?MenuExporter $menuExporter = null,
        ?MenuImporter $menuImporter = null,
        array $routeNameExcludePatterns = [],
        array $locales = [],
        bool $paginationEnabled = true,
        int $paginationPerPage = 20,
        array $modalSizes = [],
        ?string $iconSelectorScriptUrl = null,
        ?string $stimulusScriptUrl = null,
        int $importMaxBytes = 2_097_152,
        int $positionStep = 100,
        ?ImportExportRateLimiter $importExportRateLimiter = null,
        bool $itemFormLiveComponentEnabled = false,
        bool $menuLock = true,
        ?DashboardMenuConfigProviderInterface $settings = null,
    ): MenuDashboardController {
        $menuRepo = $menuRepository ?? $this->createMock(MenuRepository::class);
        if ($menuLock && $menuRepo instanceof MockObject) {
            // 2.23: item-tree writes take the menu row lock first; the menu exists.
            $menuRepo->method('lockForWrite')->willReturn(true);
        }
        if ($menuRepo instanceof MockObject) {
            // 2.24: the stored edit version the forms were built from (new entities start at 1).
            $menuRepo->method('storedEditVersion')->willReturn(1);
        }
        $itemRepo = $menuItemRepository ?? $this->createMock(MenuItemRepository::class);
        if ($itemRepo instanceof MockObject) {
            $itemRepo->method('storedEditVersion')->willReturn(1);
        }
        $em          = $entityManager ?? $this->createMock(EntityManagerInterface::class);
        $exporter    = $menuExporter ?? new MenuExporter($menuRepo, $itemRepo);
        $importer    = $menuImporter ?? new MenuImporter($itemRepo, $menuRepo, $em);
        $rateLimiter = $importExportRateLimiter ?? new ImportExportRateLimiter(null, 0, 60, new MockClock());

        return new MenuDashboardController(
            $menuRepo,
            $itemRepo,
            $em,
            $router ?? $this->createMock(RouterInterface::class),
            $translator ?? $this->createMock(TranslatorInterface::class),
            $exporter,
            $importer,
            $routeNameExcludePatterns,
            $locales,
            $paginationEnabled,
            $paginationPerPage,
            $modalSizes,
            $iconSelectorScriptUrl,
            $stimulusScriptUrl,
            $importMaxBytes,
            $positionStep,
            $rateLimiter,
            $itemFormLiveComponentEnabled,
            settings: $settings,
        );
    }

    /**
     * @param FormInterface<mixed>|null $form
     */
    private function setControllerContainer(MenuDashboardController $controller, ?FormInterface $form = null, ?Environment $twig = null): void
    {
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        $formToUse   = $form ?? $this->createDefaultFormStub();
        $formFactory = $this->createMock(FormFactoryInterface::class);
        $formFactory->method('create')->willReturn($formToUse);

        $session = new Session();

        if (!$twig instanceof Environment) {
            $twig = $this->createMock(Environment::class);
            $twig->method('render')->willReturn('<html></html>');
        }

        $requestStack = new RequestStack();
        $request      = Request::create('/');
        $request->setSession($session);
        $requestStack->push($request);

        $csrfManager = $this->createMock(CsrfTokenManagerInterface::class);
        $csrfManager->method('isTokenValid')->willReturnCallback(static fn (CsrfToken $token): bool => $token->getValue() === 'test-csrf-token');

        $container = new class($router, $formFactory, $session, $twig, $requestStack, $csrfManager) implements ContainerInterface {
            public function __construct(
                private readonly RouterInterface $router,
                private readonly FormFactoryInterface $formFactory,
                private readonly Session $session,
                private readonly Environment $twig,
                private readonly RequestStack $requestStack,
                private readonly CsrfTokenManagerInterface $csrfTokenManager,
            ) {
            }

            public function get(string $id): mixed
            {
                return match ($id) {
                    'router'                      => $this->router,
                    'form.factory'                => $this->formFactory,
                    'session'                     => $this->session,
                    'twig'                        => $this->twig,
                    'request_stack'               => $this->requestStack,
                    'security.csrf.token_manager' => $this->csrfTokenManager,
                    default                       => throw new ServiceNotFoundException($id),
                };
            }

            public function has(string $id): bool
            {
                return in_array($id, ['router', 'form.factory', 'session', 'twig', 'request_stack', 'security.csrf.token_manager'], true);
            }
        };

        $controller->setContainer($container);
    }

    private function setControllerContainerWithDynamicFormFactory(MenuDashboardController $controller, callable $createFormCallback): void
    {
        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn(new RouteCollection());
        $router->method('generate')->willReturn('/generated');

        $formFactory = $this->createMock(FormFactoryInterface::class);
        $formFactory->method('create')->willReturnCallback(static fn (string $type, mixed $data = null, array $options = []): FormInterface => $createFormCallback($type, $data, $options));

        $session = new Session();

        $twig = $this->createMock(Environment::class);
        $twig->method('render')->willReturn('<html></html>');

        $requestStack = new RequestStack();
        $request      = Request::create('/');
        $request->setSession($session);
        $requestStack->push($request);

        $csrfManager = $this->createMock(CsrfTokenManagerInterface::class);
        $csrfManager->method('isTokenValid')->willReturnCallback(static fn (CsrfToken $token): bool => $token->getValue() === 'test-csrf-token');

        $container = new class($router, $formFactory, $session, $twig, $requestStack, $csrfManager) implements ContainerInterface {
            public function __construct(
                private readonly RouterInterface $router,
                private readonly FormFactoryInterface $formFactory,
                private readonly Session $session,
                private readonly Environment $twig,
                private readonly RequestStack $requestStack,
                private readonly CsrfTokenManagerInterface $csrfTokenManager,
            ) {
            }

            public function get(string $id): mixed
            {
                return match ($id) {
                    'router'                      => $this->router,
                    'form.factory'                => $this->formFactory,
                    'session'                     => $this->session,
                    'twig'                        => $this->twig,
                    'request_stack'               => $this->requestStack,
                    'security.csrf.token_manager' => $this->csrfTokenManager,
                    default                       => throw new ServiceNotFoundException($id),
                };
            }

            public function has(string $id): bool
            {
                return in_array($id, ['router', 'form.factory', 'session', 'twig', 'request_stack', 'security.csrf.token_manager'], true);
            }
        };

        $controller->setContainer($container);
    }

    /**
     * @return FormInterface<mixed>
     */
    private function createDefaultFormStub(): FormInterface
    {
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(false);
        $form->method('isValid')->willReturn(false);
        $form->method('getData')->willReturn([]);
        $form->method('createView')->willReturn($this->createFormViewStub());

        return $form;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return FormInterface<mixed>
     */
    private function createSubmittedValidFormStub(array $data = []): FormInterface
    {
        $form = $this->createMock(FormInterface::class);
        $form->method('handleRequest')->willReturnSelf();
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn($data);
        $form->method('createView')->willReturn($this->createFormViewStub());

        return $form;
    }

    private function createFormViewStub(): FormView
    {
        $view = new FormView();

        $tokenView                = new FormView($view);
        $tokenView->vars['value'] = 'test-csrf-token';
        $view->children['_token'] = $tokenView;

        $qView                = new FormView($view);
        $qView->vars['value'] = '';
        $view->children['q']  = $qView;

        $treeView                = new FormView($view);
        $treeView->vars['value'] = '';
        $view->children['tree']  = $treeView;

        return $view;
    }

    /**
     * @param array<string, string> $modalSizes
     *
     * @return array{menu_form: string, copy: string, item_form: string, delete: string}
     */
    private function invokeResolveModalClasses(array $modalSizes): array
    {
        $m = new ReflectionMethod(MenuDashboardController::class, 'resolveModalClasses');

        return $m->invoke(null, $modalSizes);
    }

    /**
     * @param list<mixed> $args
     */
    private function invokePrivate(object $object, string $method, array $args = []): mixed
    {
        $ref = new ReflectionClass($object);
        $m   = $ref->getMethod($method);

        return $m->invoke($object, ...$args);
    }

    private function setId(object $entity, int $id): void
    {
        $ref = new ReflectionProperty($entity::class, 'id');
        $ref->setValue($entity, $id);
    }

    private function createPostRequestWithCsrf(): Request
    {
        $request = Request::create('/', 'POST');
        $request->request->set('_token', 'test-csrf-token');

        return $request;
    }
}
