# Read-Only Split Notice

This repository is a read-only split of [`aetah/php-openid-toolkit`](https://github.com/aetah/php-openid-toolkit).

- Development happens in the monorepo.
- Feature PRs and issues should be opened against `aetah/php-openid-toolkit`.
- This split repository is published from the monorepo and should not be treated as the source of truth.

# JRD

Generic PHP library for parsing, validating, and serializing JSON Resource Descriptors (JRD).

## Scope

This package provides:

- immutable JRD domain models
- parsing from arrays and JSON
- serialization to arrays and JSON
- JRD-specific structural validation

It deliberately does not provide WebFinger URL building, HTTP transport, or framework integration.

## Optional fields

A missing subject is represented by null and omitted when writing JSON.
A link must have a relation, but may omit both href and template.
Applications requiring a subject or target should check for it explicitly.
An empty descriptor serializes as a JSON object. The runtime requires
PHP 8.1 or later and the development tools require PHP 8.3 or later.

## Install

```bash
composer require aetah/jrd
```

## Quick Start

```php
<?php

declare(strict_types=1);

use Aetah\Jrd\Service\JrdParser;
use Aetah\Jrd\Service\JrdSerializer;

$parser = new JrdParser();
$serializer = new JrdSerializer();

$jrd = $parser->parseJson('{"subject":"acct:alice@example.com"}');

$json = $serializer->toJson($jrd);
```

## Quality Checks

### Run Static Analysis

```bash
composer analyse
```

### Run Tests

```bash
composer test
```

### Clean Build Artifacts

```bash
composer clean
```

### Run Test Coverage

```bash
composer test:coverage
```

### Run Style Checks

```bash
composer lint
```

### Fix Style Checks

```bash
composer lint:fix
```

## License

Licensed under `AGPL-3.0-or-later`. See `LICENSE` for details.
