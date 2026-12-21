# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- `ReflectionClass::getAnnotations()` and `ReflectionMethod::getAnnotations()` skip an attribute whose class does not exist, as PHP does until the attribute is instantiated. An attribute from a package that is not installed (a `require-dev` one in production) no longer breaks the code that reads the others.

## 2.21.0 - 2026-11-22

### Security
- `new Aspect()` without a directory writes proxies to a per-user `ray-aop-<uid>` directory (mode 0700) under the system temp dir, and throws `DirectoryNotPrivateException` if another user can write to it. If you pass a script directory yourself, make sure no other user can write to it ([GHSA-hx92-2qxg-m977](https://github.com/ray-di/Ray.Aop/security/advisories/GHSA-hx92-2qxg-m977)).
- An interceptor name containing a newline can no longer inject code into a generated proxy.

### Changed
- Weaving a class that is not the first class in its file throws `MultipleClassInOneFileException`; it used to return the name of a class that does not exist.

### Fixed
- A class whose attribute contains `Foo::class` followed by another name (e.g. a named argument) compiles instead of failing with `CompilationFailedException`.
- The deprecated `Ray\ServiceLocator\Cache` returns cached values that contain `'` or `\` unchanged.

## 2.20.3 - 2026-11-17

### Fixed
- Strings in the attribute arguments and parameter default values of weaved methods keep their whitespace; `#[Link(title: 'Next page')]` read back as `'Nextpage'`.

## 2.20.2 - 2026-09-03

### Fixed
- Write weaved class files atomically so concurrent processes never `require` a half-written file (regression of #137 since 2.15.0). (#266)

## 2.20.1 - 2026-08-07

### Fixed
- Codegen no longer produces unparsable proxies (`CompilationFailedException`) for class declarations that put the body brace on the same line as the implements list, or split the implements list over multiple lines (which dropped every interface after the first). Generated proxies are invalidated via an `AopCode::GENERATION` bump, so stale cached proxies regenerate once after upgrade. (#264)

## 2.20.0 - 2026-07-15

### Changed
- Proxy dispatch is now a direct `parent::method(...)` first-class callable (no double dispatch through the proxy); intercepted-call overhead roughly halved. Generated proxies are invalidated via `AopCode::GENERATION` — existing script dirs regenerate once after upgrade (stale files are ignored, not loaded). (#260)
- Faster weave/`newInstance` path: cache weaved class names, instantiate with `new $class(...$args)` instead of reflection, and match attributes without instantiating them during bind. (#259)
- Annotation-order (onion) binding now respects attribute inheritance (`is_a`, aligned with #255). Methods annotated with a subclass attribute may get a different interceptor order than before (they were previously bound only in the default phase). (#259)
- Weaved methods include an always-on `//` comment listing bound interceptor short class names (self-documenting generated code; no runtime cost). (#262)

### Fixed
- `Compiler::compile()` now (re)emits the weaved class file even when the class is already declared in the process but the file is missing, so a compile pipeline that cleans and recompiles produces complete output for runtime loaders that resolve weaved classes by name. (#261)
- Infinite recursion when an interceptor invoked another intercepted method on the same instance via `getThis()`. Such nested calls are now intercepted normally (previously interception state was corrupted). (#260)
- Codegen no longer corrupts generated method code containing `$1`-style sequences (`preg_replace` backreference bug in `AopCode::insert()`). (#260)
- Bind/match no longer instantiates method attributes via `getAnnotations()`/`getAnnotation()`, so a broken attribute constructor on an unrelated method cannot fatal `bind()`. (#259)
- `Weaver` serialization excludes the in-process weaved-class cache so a restored Weaver in another process reloads class files instead of assuming FQNs are already defined. (#259)

### Removed
- Internal API: `AopCode::INTERCEPT_STATEMENT` public const, `_intercept()`, `_isAspect`; `AopCode::resolveInterceptTrait()` is now private. (#260)

## [2.19.1] - 2026-01-24

### Fixed
- `getAnnotation()` now matches child classes by default using `ReflectionAttribute::IS_INSTANCEOF` (#254, #255)

## [2.19.0] - 2025-11-17

### Changed
- **BREAKING**: Removed PECL extension support (#248, refs #242)
  - Migration: Use proxy-based AOP with `$aspect->bind() + newInstance()` instead
  - Backward-compatible deprecation stubs provided in `src-deprecated/`
- Replace `@readonly` annotations with native `readonly` keyword (#249)

## [2.18.0] - 2025-02-23

### Added
- Support for AOP targeting PHP 8.2 readonly classes (#238)
- Template annotation into ReflectionClass (#239)

## [2.17.3] - 2025-02-14

### Fixed
- Rolled back to the state of v2.17.1 to address a breaking change introduced in v2.17.2

### Impact
- If you are using v2.17.2, please update to v2.17.3 as soon as possible

## [2.17.2] - 2025-02-14 (DEPRECATED - Breaking BC)

**This release is deprecated for breaking BC. Reverted in 2.17.3.**

### Changed
- ~~Add support for readonly class in PHP 8.2 (#236)~~

### Contributors
- @ngmy made their first contribution in #236

## [2.17.1] - 2025-02-08

### Fixed
- Remove extra `<?php` (#228)
- Fix Windows test (#234)
- Fix return type of getConstructor (#233)

### Added
- Add centralized type definitions in Types.php (#229)

### Changed
- Update license copyright year(s) (#230)

### Contributors
- @hanahiroAze made their first contribution in #228

## [2.17.0] - 2024-11-15

### Added
- PHP 8.4 compatibility (#220)
- PHPDoc type annotations for Psalm (#221)
- Method parameter attributes support (#227)
- Stability section to README files (#226)

### Changed
- Update Demo using Aspect class (#222)
- Extract PECL code from Aspect to PeclAspect (#223)
- Binding multiple interceptors with multiple bindings in PECL AOP (#225)
- Organizing comments and unnecessary files (#224)

## [2.16.2] - 2024-09-03

### Fixed
- Bug with annotated with matcher (#219)

### Changed
- Update Aspect.php (#218)

### Contributors
- @denise-kao made their first contribution in #218

## [2.16.1] - 2024-08-27

### Fixed
- Fix an issue where the same class would not compile in multiple contexts (#217)

### Added
- Add PHP class diagram HTML page (#216)

### Changed
- Update Technical Information (#215)

## [2.16.0] - 2024-07-07 "Tanabata"

### Added
- **New `Aspect` class** - Simplifies API and improves PECL extension integration
- PECL extension support with `weave()` method
- PHP class diagram (#213)

### Changed
- **BREAKING**: API simplified - use `Aspect` class instead of `Pointcut`, `Bind`, and `Weaver`
- `newInstance` method is now part of `Aspect` class, not `Weaver`

### Migration Guide

**Before (2.0.0 to 2.15.x):**
```php
$pointcut = new Pointcut(
    (new Matcher())->any(),
    (new Matcher())->annotatedWith(NotOnWeekends::class),
    [new WeekendBlocker()]
);
$bind = (new Bind)->bind(RealBillingService::class, [$pointcut]);
$billing = (new Weaver($bind, $tmpDir))->newInstance(RealBillingService::class, []);
```

**After (2.16.0+):**
```php
$aspect = new Aspect();
$aspect->bind(
    (new Matcher())->any(),
    (new Matcher())->annotatedWith(NotOnWeekends::class),
    [new WeekendBlocker()]
);
$billing = $aspect->newInstance(RealBillingService::class);
```

## [2.15.2] - 2024-05-20

### Added
- Support enum in attribute arguments (#212)

## [2.15.1] - 2024-05-13

### Fixed
- Fixed to not make `mixed` nullable (#211)

## [2.15.0] - 2024-04-21

### Added
- PHP 8.3 compatibility (#204)
- Create own codegen (#205)
- Validate tmp directory (#209)

### Changed
- Update license copyright year(s) (#207)

## [2.14.0] - 2023-09-11

### Changed
- Soothe Psalm (#200)
- Ignore anonymous class compilation (#202)

### Removed
- Doctrine annotation reader (#203)

## [2.13.1] - 2023-01-13

### Changed
- Update license copyright year(s) (#198)
- Bump php-parser to ^4.13.2 (#199)

## [2.13.0] - 2022-12-12

### Added
- PHP 8.2 compatibility (#196)
- Create attribute_reader.php for [performance boost](https://ray-di.github.io/manuals/1.0/ja/performance_boost.html) (#197)

## [2.12.4] - 2022-09-28

### Changed
- Improve compile performance (#192, #195)

## [2.12.3] - 2022-06-24

### Added
- PHP 8.2-alpha support (#190)

## [2.12.2] - 2022-03-09

### Added
- Support PHP 7.2 (#189)

## [2.12.1] - 2022-02-21

### Fixed
- Fix wrong compiled method of parent (#188)

## [2.12.0] - 2022-01-28

### Added
- Parent method intercept (#181)
- Add update license year action (#184)

### Changed
- Bump PHPStan (#186)

### Contributors
- @NaokiTsuchiya made their first contribution in #181
- @github-actions made their first contribution in #185

## [2.11.0] - 2021-10-31

### Added
- PHP 8.1 support (#177)
- Template annotation into ReflectionMethod::getAnnotation (#179)

### Contributors
- @sasezaki made their first contribution in #179

## [2.10.0] - 2021-01-13

### Added
- **PHP 8 attributes support**
- Add [Service Locator](https://github.com/ray-di/Ray.Aop/blob/2.10.0/sl-src/ServiceLocator.php) for annotation/attribute reader

### Changed
- CI: Migrate from Travis CI to GitHub Actions
- Add phpmd check

[2.19.1]: https://github.com/ray-di/Ray.Aop/compare/2.19.0...2.19.1
[2.19.0]: https://github.com/ray-di/Ray.Aop/compare/2.18.0...2.19.0
[2.18.0]: https://github.com/ray-di/Ray.Aop/compare/2.17.2...2.18.0
[2.17.3]: https://github.com/ray-di/Ray.Aop/compare/2.17.2...2.17.3
[2.17.2]: https://github.com/ray-di/Ray.Aop/compare/2.17.1...2.17.2
[2.17.1]: https://github.com/ray-di/Ray.Aop/compare/2.17.0...2.17.1
[2.17.0]: https://github.com/ray-di/Ray.Aop/compare/2.16.2...2.17.0
[2.16.2]: https://github.com/ray-di/Ray.Aop/compare/2.16.1...2.16.2
[2.16.1]: https://github.com/ray-di/Ray.Aop/compare/2.16.0...2.16.1
[2.16.0]: https://github.com/ray-di/Ray.Aop/compare/2.15.2...2.16.0
[2.15.2]: https://github.com/ray-di/Ray.Aop/compare/2.15.1...2.15.2
[2.15.1]: https://github.com/ray-di/Ray.Aop/compare/2.15.0...2.15.1
[2.15.0]: https://github.com/ray-di/Ray.Aop/compare/2.14.0...2.15.0
[2.14.0]: https://github.com/ray-di/Ray.Aop/compare/2.13.1...2.14.0
[2.13.1]: https://github.com/ray-di/Ray.Aop/compare/2.13.0...2.13.1
[2.13.0]: https://github.com/ray-di/Ray.Aop/compare/2.12.4...2.13.0
[2.12.4]: https://github.com/ray-di/Ray.Aop/compare/2.12.3...2.12.4
[2.12.3]: https://github.com/ray-di/Ray.Aop/compare/2.12.2...2.12.3
[2.12.2]: https://github.com/ray-di/Ray.Aop/compare/2.12.1...2.12.2
[2.12.1]: https://github.com/ray-di/Ray.Aop/compare/2.12.0...2.12.1
[2.12.0]: https://github.com/ray-di/Ray.Aop/compare/2.11.0...2.12.0
[2.11.0]: https://github.com/ray-di/Ray.Aop/compare/2.10.0...2.11.0
[2.10.0]: https://github.com/ray-di/Ray.Aop/compare/2.9.9...2.10.0
