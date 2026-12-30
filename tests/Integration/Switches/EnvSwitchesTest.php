<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Tests\Integration\Switches;

use Nowo\DashboardMenuBundle\EventSubscriber\DashboardAccessSubscriber;
use Nowo\DashboardMenuBundle\Security\AllowAllDashboardMenuAccessChecker;
use Nowo\DashboardMenuBundle\Security\ConfigurableDashboardMenuAccessChecker;
use Nowo\DashboardMenuBundle\Service\MenuTreeLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\Exception\EnvNotFoundException;
use Symfony\Component\Filesystem\Filesystem;

use function assert;

/**
 * Options written as `%env(...)%` on a real kernel (compiled and dumped, debug off): the value counts at run time, or the
 * build says that the option takes a literal.
 */
final class EnvSwitchesTest extends TestCase
{
    private const SWITCH = '%env(bool:NOWO_TEST_SWITCH)%';

    protected function setUp(): void
    {
        (new Filesystem())->remove(SwitchesKernel::root());
    }

    protected function tearDown(): void
    {
        self::setVariable(null);
        (new Filesystem())->remove(SwitchesKernel::root());
    }

    /**
     * @return iterable<string, array{array<string, mixed>, string|null, string}>
     */
    public static function refusals(): iterable
    {
        yield 'variable' => [['security' => ['allow_unauthenticated' => self::SWITCH]], null, 'test'];
        yield 'variable and access_checker' => [['security' => ['allow_unauthenticated' => self::SWITCH, 'access_checker' => 'app.checker']], null, 'test'];
        yield 'variable left by when@<env>' => [[], 'literal_overrides_variable', 'other'];
        yield 'variable set by when@<env>' => [[], 'variable_overrides_literal', 'variable'];
        yield 'parameter that holds a variable' => [[], 'parameter_variable', 'test'];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('refusals')]
    public function testAllowUnauthenticatedRefusesAVariable(array $config, ?string $file, string $environment): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_dashboard_menu.security.allow_unauthenticated" must be a literal true or false');
        $this->container($config, $file, $environment);
    }

    /**
     * @return iterable<string, array{array<string, mixed>, string}>
     */
    public static function pages(): iterable
    {
        yield 'web_ui.enabled' => [['web_ui' => ['enabled' => self::SWITCH]], 'web_ui.enabled'];
        yield 'dashboard.enabled' => [['dashboard' => ['enabled' => self::SWITCH], 'web_ui' => []], 'web_ui.enabled'];
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('pages')]
    public function testASwitchOfThePagesRefusesAVariable(array $config, string $key): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('"nowo_dashboard_menu.' . $key . '" must be a literal true or false');
        $this->container($config, uiKit: false);
    }

    /**
     * @param array<string, mixed> $config
     */
    #[DataProvider('pages')]
    public function testASwitchOfThePagesRefusesAVariableWithUiKit(array $config): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->container($config);
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function testALiteralFalseTurnsThePagesOff(bool $uiKit): void
    {
        $container = $this->container(['web_ui' => ['enabled' => false]], uiKit: $uiKit);

        self::assertFalse($container->getParameter('nowo_dashboard_menu.web_ui.enabled'));
    }

    /**
     * @return iterable<string, array{string, string, class-string}>
     */
    public static function literals(): iterable
    {
        yield 'true replaces the variable' => ['literal_overrides_variable', 'on', AllowAllDashboardMenuAccessChecker::class];
        yield 'false replaces the variable' => ['literal_overrides_variable', 'off', ConfigurableDashboardMenuAccessChecker::class];
        yield 'other environment' => ['variable_overrides_literal', 'other', ConfigurableDashboardMenuAccessChecker::class];
        yield 'parameter that holds false' => ['parameter_literal', 'test', ConfigurableDashboardMenuAccessChecker::class];
        yield 'parameter that holds true' => ['parameter_literal', 'on', AllowAllDashboardMenuAccessChecker::class];
    }

    /**
     * @param class-string $checker
     */
    #[DataProvider('literals')]
    public function testALiteralChoosesTheAccessChecker(string $file, string $environment, string $checker): void
    {
        $container = $this->container([], $file, $environment);

        self::assertInstanceOf($checker, (new ReflectionProperty(DashboardAccessSubscriber::class, 'accessChecker'))->getValue($container->get(DashboardAccessSubscriber::class)));
    }

    /**
     * @return iterable<string, array{array<string, mixed>, class-string, string}>
     */
    public static function switches(): iterable
    {
        yield 'strict_permission_checker' => [['strict_permission_checker' => self::SWITCH], MenuTreeLoader::class, 'strictPermissionChecker'];
    }

    /**
     * @param array<string, mixed> $config
     * @param class-string $service
     */
    #[DataProvider('switches')]
    public function testASwitchFollowsTheVariable(array $config, string $service, string $property): void
    {
        self::setVariable('0');
        self::assertFalse($this->property($config, $service, $property));
        self::setVariable('1');
        self::assertTrue($this->property($config, $service, $property), 'same container');
        self::setVariable('yess');
        self::assertFalse($this->property($config, $service, $property), 'text that is not a boolean');
        self::setVariable(null);
        $this->expectException(EnvNotFoundException::class);
        $this->property($config, $service, $property);
    }

    /**
     * @param array<string, mixed> $config
     * @param class-string $service
     */
    private function property(array $config, string $service, string $property): mixed
    {
        return (new ReflectionProperty($service, $property))->getValue($this->container($config)->get($service));
    }

    /**
     * Services of a fresh kernel. The container is built once per test, then read from its dump.
     *
     * @param array<string, mixed> $config
     */
    private function container(array $config, ?string $file = null, string $environment = 'test', bool $uiKit = true): ContainerInterface
    {
        $kernel = new SwitchesKernel($config, $file, $environment, $uiKit);
        $kernel->boot();
        $container = $kernel->getContainer()->get('test.service_container');
        assert($container instanceof ContainerInterface);

        return $container;
    }

    private static function setVariable(?string $value): void
    {
        $_ENV['NOWO_TEST_SWITCH'] = $value; // @phpstan-ignore frankenphp.worker.noEnvMutation
    }
}
