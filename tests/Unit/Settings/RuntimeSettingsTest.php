<?php

declare(strict_types=1);

namespace Nowo\DashboardMenuBundle\Tests\Unit\Settings;

use Nowo\DashboardMenuBundle\Controller\Dashboard\MenuDashboardController;
use Nowo\DashboardMenuBundle\DependencyInjection\Configuration;
use Nowo\DashboardMenuBundle\DependencyInjection\DashboardMenuExtension;
use Nowo\DashboardMenuBundle\Settings\ConfiguredDashboardMenuConfigProvider;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuConfig;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuConfigProviderInterface;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuRuntimeSettingsSection;
use Nowo\DashboardMenuBundle\Settings\DashboardMenuSettings;
use Nowo\DashboardMenuBundle\Settings\InstanceSettingsDashboardMenuConfigProvider;
use Nowo\DashboardMenuBundle\Tests\Support\RecordingInstanceSettings;
use Nowo\InstanceSettingsBundle\NowoInstanceSettingsBundle;
use Nowo\InstanceSettingsBundle\Section\SettingField;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Log\AbstractLogger;
use RuntimeException;
use Stringable;
use Symfony\Component\Config\Definition\ArrayNode;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\NodeInterface;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\Config\Definition\PrototypedArrayNode;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Validator\Constraints\Range;

use function array_filter;
use function array_keys;
use function array_map;
use function array_pop;
use function array_values;
use function iterator_to_array;
use function json_encode;
use function sort;

use const JSON_THROW_ON_ERROR;

/**
 * REQ-RUNTIME-004: the settings port, its providers, the Instance Settings section, the declared settings and the
 * extension wiring.
 */
#[CoversClass(DashboardMenuConfig::class)]
#[CoversClass(ConfiguredDashboardMenuConfigProvider::class)]
#[CoversClass(InstanceSettingsDashboardMenuConfigProvider::class)]
#[CoversClass(DashboardMenuRuntimeSettingsSection::class)]
#[CoversClass(DashboardMenuSettings::class)]
#[CoversClass(DashboardMenuExtension::class)]
final class RuntimeSettingsTest extends TestCase
{
    public function testNoOverrideByDefault(): void
    {
        self::assertNull((new DashboardMenuConfig())->perPage);
        self::assertNull((new ConfiguredDashboardMenuConfigProvider())->current()->perPage);
    }

    public function testEveryValueIsValidated(): void
    {
        self::assertSame(50, (new DashboardMenuConfig(50))->perPage);
        self::assertSame(DashboardMenuConfig::MIN_PER_PAGE, (new DashboardMenuConfig(0))->perPage, 'a stored 0 never switches pagination off');
        self::assertSame(DashboardMenuConfig::MIN_PER_PAGE, (new DashboardMenuConfig(-5))->perPage);
        self::assertSame(DashboardMenuConfig::MAX_PER_PAGE, (new DashboardMenuConfig(10_000_000))->perPage);
        foreach (['50', 50.5, true, [], null, ''] as $notAnInteger) {
            self::assertNull((new DashboardMenuConfig($notAnInteger))->perPage);
        }
    }

    public function testInstanceSettingsProviderReadsTheStoreOnEveryCall(): void
    {
        $settings = new RecordingInstanceSettings();
        $provider = new InstanceSettingsDashboardMenuConfigProvider($settings);

        self::assertNull($provider->current()->perPage, 'an empty field means no override');

        $settings->values = ['dashboard_menu.per_page' => 75];
        self::assertSame(75, $provider->current()->perPage);

        $settings->values = ['dashboard_menu.per_page' => 99_999_999];
        self::assertSame(DashboardMenuConfig::MAX_PER_PAGE, $provider->current()->perPage);

        $settings->values = ['dashboard_menu.per_page' => 'many'];
        self::assertNull($provider->current()->perPage);
    }

    public function testOnlyRuntimeKeysAreRead(): void
    {
        $settings = new RecordingInstanceSettings(['dashboard_menu.dashboard.import_export_rate_limit.limit' => 0, 'dashboard_menu.secret' => 'x']);
        (new InstanceSettingsDashboardMenuConfigProvider($settings))->current();

        self::assertSame(array_map(static fn (string $key): string => 'dashboard_menu.' . $key, DashboardMenuSettings::runtimeKeys()), $settings->keys);
        self::assertSame([], $settings->secretKeys);
    }

    public function testAStoreThatCannotBeReadFallsBackAndLogsTheClassOnly(): void
    {
        $logger = new class extends AbstractLogger {
            /** @var list<array{mixed, string|Stringable, array<mixed>}> */
            public array $records = [];

            public function log($level, string|Stringable $message, array $context = []): void
            {
                $this->records[] = [$level, $message, $context];
            }
        };
        $settings = new RecordingInstanceSettings([], new RuntimeException('detail that must not leak'));

        self::assertNull((new InstanceSettingsDashboardMenuConfigProvider($settings, $logger))->current()->perPage);
        self::assertSame(['exception_class' => RuntimeException::class], $logger->records[0][2]);
        self::assertStringNotContainsString('must not leak', json_encode($logger->records, JSON_THROW_ON_ERROR));

        // No logger: still falls back.
        self::assertNull((new InstanceSettingsDashboardMenuConfigProvider($settings))->current()->perPage);
    }

    public function testDeclaredSettingsAndRuntimeKeys(): void
    {
        self::assertSame(DashboardMenuSettings::SETTINGS, DashboardMenuSettings::settings());
        self::assertSame(['per_page'], DashboardMenuSettings::runtimeKeys());
        self::assertSame([], $this->keysWhere('secret', true));
        self::assertSame(['per_page'], $this->keysWhere('env_only', false));

        // Rule 6: resource limits, security controls and wiring stay env-only.
        $envOnly = $this->keysWhere('env_only', true);
        foreach (['dashboard.import_export_rate_limit.limit', 'dashboard.pagination.enabled', 'security.access_roles', 'cache.ttl', 'dashboard.import_max_bytes'] as $key) {
            self::assertContains($key, $envOnly);
        }
    }

    public function testDeclaredSettingsAreEveryConfigurationKey(): void
    {
        $tree     = (new Configuration())->getConfigTreeBuilder()->buildTree();
        $leaves   = $this->leaves($tree);
        $declared = array_map(static fn (array $setting): string => $setting['config'], array_values(DashboardMenuSettings::SETTINGS));

        sort($leaves);
        sort($declared);
        self::assertSame($leaves, $declared, 'docs/CONFIGURATION.md and DashboardMenuSettings::SETTINGS list every configuration key');
    }

    public function testSectionDeclaresTheRuntimeFieldsOnly(): void
    {
        $section = new DashboardMenuRuntimeSettingsSection();
        self::assertSame('dashboard_menu', $section->getName());
        self::assertSame('NowoDashboardMenuBundle', $section->getTranslationDomain());
        self::assertSame('settings.dashboard_menu.label', $section->getLabel());
        self::assertSame('settings.dashboard_menu.intro', $section->getIntro());
        self::assertSame('tabler:menu-2', $section->getIcon());

        $fields = iterator_to_array($section->getFields(), false);
        self::assertSame(DashboardMenuSettings::runtimeKeys(), array_map(static fn (SettingField $field): string => $field->name, $fields));
        $ranges = array_values(array_filter($fields[0]->constraints, static fn (mixed $constraint): bool => $constraint instanceof Range));
        self::assertSame([DashboardMenuConfig::MIN_PER_PAGE, DashboardMenuConfig::MAX_PER_PAGE], [$ranges[0]->min, $ranges[0]->max]);
    }

    public function testExtensionDefaultsToTheConfiguredProvider(): void
    {
        $container = $this->loaded([]);

        self::assertSame(ConfiguredDashboardMenuConfigProvider::class, (string) $container->getAlias(DashboardMenuConfigProviderInterface::class));
        self::assertTrue($container->getAlias(DashboardMenuConfigProviderInterface::class)->isPublic());
        self::assertFalse($container->hasDefinition(DashboardMenuRuntimeSettingsSection::class));
        self::assertFalse($container->hasDefinition(InstanceSettingsDashboardMenuConfigProvider::class));
        $this->assertConsumersGetThePort($container);
    }

    public function testExtensionRegistersTheInstanceSettingsProviderAndSectionOnOptIn(): void
    {
        $container = $this->loaded(['runtime_settings' => ['source' => 'instance_settings']]);

        self::assertSame(InstanceSettingsDashboardMenuConfigProvider::class, (string) $container->getAlias(DashboardMenuConfigProviderInterface::class));
        self::assertTrue($container->getDefinition(DashboardMenuRuntimeSettingsSection::class)->hasTag(NowoInstanceSettingsBundle::SECTION_TAG));
        self::assertTrue($container->hasDefinition(ConfiguredDashboardMenuConfigProvider::class));
        $this->assertConsumersGetThePort($container);
    }

    public function testOptInWithoutInstanceSettingsFailsTheBuild(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('nowo-tech/instance-settings-bundle is not installed');
        $container = new ContainerBuilder();
        $container->setParameter('kernel.environment', 'test');
        (new DashboardMenuExtension('App\\Missing\\InstanceSettingsInterface'))
            ->load([[] + ['runtime_settings' => ['source' => 'instance_settings']]], $container);
    }

    public function testUnknownSourceIsRefused(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        (new Processor())->processConfiguration(new Configuration(), [[] + ['runtime_settings' => ['source' => 'database']]]);
    }

    private function assertConsumersGetThePort(ContainerBuilder $container): void
    {
        foreach ([MenuDashboardController::class] as $consumer) {
            $settings = $container->getDefinition($consumer)->getArgument('$settings');
            self::assertInstanceOf(Reference::class, $settings, $consumer);
            self::assertSame(DashboardMenuConfigProviderInterface::class, (string) $settings, $consumer);
        }
    }

    /**
     * @return list<string>
     */
    private function keysWhere(string $flag, bool $value): array
    {
        return array_keys(array_filter(DashboardMenuSettings::settings(), static fn (array $setting): bool => $setting[$flag] === $value));
    }

    /**
     * @return list<string>
     */
    private function leaves(NodeInterface $root): array
    {
        $leaves = [];
        $stack  = [[$root, '']];
        while ($stack !== []) {
            [$node, $path] = array_pop($stack);
            if ($node instanceof PrototypedArrayNode && $node->getPrototype() instanceof ArrayNode) {
                $stack[] = [$node->getPrototype(), $path . '.*'];
            } elseif ($node instanceof ArrayNode && !$node instanceof PrototypedArrayNode) {
                foreach ($node->getChildren() as $name => $child) {
                    $stack[] = [$child, $path === '' ? $name : $path . '.' . $name];
                }
            } else {
                $leaves[] = $path;
            }
        }

        return $leaves;
    }

    /**
     * @param array<string, mixed> $config
     */
    private function loaded(array $config): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.environment', 'test');
        (new DashboardMenuExtension())->load([[] + $config], $container);

        return $container;
    }
}
