<!-- languages --> <a href="sdk.md">English</a> · <a href="../../ru/examples/sdk.md">Русский</a> <!-- /languages -->
# Example Records SDK <a id="section-1"></a>

Records is a small, runnable example for **authors of SDKs**. It shows how one client,
request and set of DTOs form a Composer package that works in plain PHP and Laravel.
Use it as a reference or copy the parts you need into your own namespace. Applications
using an existing provider SDK do not need to install this example.

The service is fictional: running the example uses local responses and makes no HTTP
calls. It does not require credentials, a server, a database or a queue worker.

## The API being described <a id="api"></a>

| Part | Example contract |
| --- | --- |
| Operation | GET /records/{id}; id is a path parameter |
| Success | The data object contains record fields, author/contact, tags, assets, cover and the localized_titles dictionary |
| Webhook | The same data envelope and DTOs; the original JSON goes into hydrateJson() |
| DTO | Readonly DTO graph, enum, dates, typed collection and discriminator variants; unknown fields in _extra |
| Error | HTTP 404 via resolved(); seventeen malformed bodies via raw() and hydrateJson() with field diagnostics |
| Authentication | Optional Bearer token; the local example uses none |

The [fixtures](../../example/sdk/fixtures/record.json) are the source for this teaching
contract, not evidence about a real provider. The SDK has one resource and one operation;
DTO features are covered below; other mechanisms have [topic examples](README.md).

## Read it in this order <a id="learning-path"></a>

1. Run the example below and inspect the DTO and error it produces.
2. Follow run.php → client → resource → request → response DTO in the source table.
3. Adapt the URL, operation and mapping to confirmed responses from your own API.
   ClientConfigFactory supplies shared runtime defaults; its create() constructs a standalone config.
4. Install the same sources as a package, then follow the
   [Laravel SDK author guide](https://github.com/apisutra/laravel/blob/master/docs/en/guides/sdk/laravel.md)
   to add framework defaults and DI. No second client, DTO set or bridge package is needed.

## Install as a package <a id="section-2"></a>

`example/records-sdk` is a local example, not published on Packagist. In an application with a compatible ApiSutra version installed, run:

```bash
composer config repositories.records-example path vendor/apisutra/php/docs/example/sdk
composer require "example/records-sdk:@dev"
```

For a checkout, replace the vendor path with the absolute path to its `docs/example/sdk`. Configure the Composer repository in the application. SDK classes use the SDK's own PSR-4 configuration; Laravel loads the provider automatically. Settings, optional publishing, and DI are described in the [consumer guide](https://github.com/apisutra/laravel/blob/master/docs/en/guides/integration/laravel.md). When building a real SDK, replace the example name, namespace, and API data.

## Run <a id="section-3"></a>

From the ApiSutra checkout after `composer install`:

```bash
php docs/example/sdk/run.php
```

From an application with the package installed:

```bash
php vendor/apisutra/php/docs/example/sdk/run.php
```

If the example is installed as a separate package:

```bash
php vendor/example/records-sdk/run.php
```

The output is formatted JSON with eight sections:

| Section | What to inspect |
| --- | --- |
| dto | Author/contact objects, enum, tags, known and unknown attachments, cover, translations, 185 seconds from `03:05`, exact large ID and file preview |
| serialized | Actual `toArray()` of the entire graph: mapped names, UTC dates, enum value, cast back to `03:05`, Base64 and unknown fields |
| copy | A new title from `with()` alongside the unchanged original |
| standalone | Separate hydration of existing PHP data; variants at the JSON root and the small attribute-only model's `from()` |
| webhook | The same model from the original webhook JSON, using the client's hydration configuration |
| defaults | Fallback ID, missing/null title, absent collection, nullable date, revision 0 and an explicit author name overriding its default provider |
| literalDefault | The required nullable parameter in [RecordRevision](../../example/sdk/demo/RecordRevision.php) receives `null` for a missing revision and keeps the supplied `0`. |
| httpError | `failed: true`, `status: 404` |
| hydrationErrors | Seventeen failures: code/reason, DTO path, sourcePath/kind and HTTP status 200; alongside reason/sourcePath for the same body at the webhook JSON entry point |

## DTO features in this SDK <a id="dto-features"></a>

Start with the [response model](../../example/sdk/src/Resources/Records/Get/GetRecordResponseDto.php)
and its [JSON fixture](../../example/sdk/fixtures/record.json). Models and conversions
belong to `Resources/Records/Get/`; nested models are in `Dto/`.
`Webhook/RecordPayload` describes the data envelope and reuses the response model.

| Feature | Where it is visible |
| --- | --- |
| From + fallback, To, Map | record_id/id, state/status and outgoing field names |
| Nested path | metrics.rating becomes rating; unread metrics.votes remains in _extra |
| Readonly and ConstructorValue | kind=record; attachment types are checked against constructor-assigned values |
| Nested DTO graph | AuthorDto → ContactDto, including extras at both levels |
| Default provider | Missing display_name is built from first_name/last_name; explicit input wins |
| Typed collection | TagCollection validates TagDto items and provides first/count/mapToArray; missing tags becomes an empty collection |
| ListShape | related_ids requires a list of integers; assets extracts each value and hydrates AttachmentDto |
| DtoVariants on a type | One AttachmentDto map selects an image or document in the assets list, the single cover field and at the JSON root |
| Typed fallback | Unknown type=audio becomes RawAttachmentDto with the entire node in raw; errors in known models do not become fallbacks |
| Shape validation before a cast | InputShape(Object) checks localized_titles, then LocalizedTitlesCast checks language codes and string values |
| Original webhook JSON | hydrateJson() preserves object/list distinctions; settings come from the same ClientConfig |
| No silent item loss | Wrapper rank and extra fields of known variants survive in _extra; unknown variants remain in the list |
| Dates and output timezone | DateTimeFrom validates DATE_ATOM; DateTimeTo serializes the same instant in UTC |
| Enum | RecordStatus provides a typed value and title(); DtoSerialize selects the raw value for toArray() |
| Custom bidirectional cast | ReadingTimeCast converts MM:SS ↔ seconds with bounds and format checks |
| Inline file | DataUriBase64FileCast creates Base64File; toArray() returns plain Base64. This small preview is materialized, not streamed |
| Missing/null/defaults | DefaultValue for title, EmptyStringAsNull for description/phone, nullable updatedAt, ForbidExplicitNull for revision |
| Strict scalars and exact IDs | Numeric strings fail for int fields; external_id stays a string with all digits |
| Preserved extra data | Root, author, contacts, tags, variants and each-wrapper remainders retain false, zero, null and empty lists |
| Serialization and copies | toArray() applies attributes recursively; with() creates a shallow immutable copy |
| Diagnostics | data.author.contact.email points to /data/author/contact/email; attachment paths include their original value wrapper |

For example, after extracting `$record` in run.php:

```php
$name = $record->author->displayName;
$email = $record->author->contact->email;
$firstTag = $record->tags->first()?->name;
$statusTitle = $record->status->title();
$array = $record->toArray();
$renamed = $record->with(title: 'Обновлённая запись');
```

`toArray()` is the declared DTO representation, not a byte-for-byte reconstruction
of the response: input wrappers are projected into DTOs, names/formats follow output
rules, unknown fields are retained in `_extra`, and unknown attachments in `RawAttachmentDto::raw`.
It is not automatically a request body. [HTTP serialization has its own rules](../reference/serialization/dto-output.md).
The main README keeps a shortened model; [additional DTO examples](../guides/dto/showcase.md)
cover other model styles and request serialization.
For a walkthrough of the new mapping, see the [DTO catalog](dto-showcase.md#json-mapping).

## One SDK, three environments <a id="environments"></a>

| Environment | How to use the same classes |
| --- | --- |
| Plain PHP | Build DemoClient explicitly with ClientConfigFactory::create() and a transport; run.php demonstrates this |
| Laravel without apisutra/laravel | Use the same explicit construction or run.php; discovery and config:cache remain safe, automatic SDK client/request DI reports how to install the adapter |
| Laravel with apisutra/laravel | Discovery registers the client and requests; use app(DemoClient::class) or injection, with application configuration |

The SDK requires apisutra/php and only **suggests** apisutra/laravel. Composer does not
install suggestions. The application explicitly installs the adapter when it wants
Laravel integration. A Laravel-only SDK can instead require the adapter. Neither variant
needs a separate SDK bridge package.

The Laravel factory reuses ClientConfigFactory::defaults() through the adapter's
ClientConfigFactory. Application debug/environment defaults are read during construction;
containerProvider stays null so the config does not pin the Application. Explicit client,
transport and already-bound request overrides remain the application's choice.

## Source files <a id="section-4"></a>

| File | Purpose |
| --- | --- |
| [composer.json](../../example/sdk/composer.json) | Installation, PSR-4, and Laravel package discovery |
| [config/records.php](../../example/sdk/config/records.php) | Defaults, environment, and optional publishing |
| [bootstrap.php](../../example/sdk/bootstrap.php) | Autoloading the example namespace |
| [run.php](../../example/sdk/run.php) | DTO graph, serialization, standalone, webhook, defaults and failures |
| [demo/hydration-errors.php](../../example/sdk/demo/hydration-errors.php) | Seventeen malformed bodies and their diagnostics through the client and JSON entry point |
| [demo/output.php](../../example/sdk/demo/output.php) | Output helpers showing typed object access and default values |
| [DemoClient](../../example/sdk/src/DemoClient.php) | The `records()` entry point |
| [ClientConfigFactory](../../example/sdk/src/Config/ClientConfigFactory.php) | Shared runtime defaults and standalone config creation |
| [HydrationConfigFactory](../../example/sdk/src/Config/HydrationConfigFactory.php) | Strict types and collection of unknown fields in `_extra` |
| [RecordsResource](../../example/sdk/src/Resources/Records/RecordsResource.php) | Bound request creation |
| [GetRecordRequest](../../example/sdk/src/Resources/Records/Get/GetRecordRequest.php) | GET, path parameter, typed response, and retries on temporary errors |
| [GetRecordResponseDto](../../example/sdk/src/Resources/Records/Get/GetRecordResponseDto.php) | Root DTO with mapping, dates, shapes, extras and output rules |
| [AuthorDto](../../example/sdk/src/Resources/Records/Get/Dto/AuthorDto.php), [ContactDto](../../example/sdk/src/Resources/Records/Get/Dto/ContactDto.php) | Nested models, defaults and extras |
| [TagDto](../../example/sdk/src/Resources/Records/Get/Dto/TagDto.php), [TagCollection](../../example/sdk/src/Resources/Records/Get/Dto/TagCollection.php) | Typed collection items and container |
| [ImageAttachmentDto](../../example/sdk/src/Resources/Records/Get/Dto/ImageAttachmentDto.php), [DocumentAttachmentDto](../../example/sdk/src/Resources/Records/Get/Dto/DocumentAttachmentDto.php) | Discriminator variants, fixed types and inline Base64 |
| [AttachmentDto](../../example/sdk/src/Resources/Records/Get/Dto/AttachmentDto.php), [RawAttachmentDto](../../example/sdk/src/Resources/Records/Get/Dto/RawAttachmentDto.php) | Shared variants map and preservation of unknown nodes |
| [LocalizedTitlesCast](../../example/sdk/src/Resources/Records/Get/LocalizedTitlesCast.php) | Dictionary validation after InputShape |
| [RecordPayload](../../example/sdk/src/Webhook/RecordPayload.php) | Webhook envelope using the same record model |
| [RecordStatus](../../example/sdk/src/Resources/Records/Get/RecordStatus.php) | Backed enum with a readable title |
| [ReadingTimeCast](../../example/sdk/src/Resources/Records/Get/ReadingTimeCast.php), [AuthorDisplayNameProvider](../../example/sdk/src/Resources/Records/Get/AuthorDisplayNameProvider.php) | Explicit custom conversion and derived default |
| [RecordDto with an attribute](../../example/sdk/src/AttributeExample/RecordDto.php) | DTO creation through from() without a client or external rules |
| [Laravel provider](../../example/sdk/src/Laravel/DemoServiceProvider.php) | Lazy client, overrides, and request registration |
| [LaravelClientConfigFactory](../../example/sdk/src/Laravel/LaravelClientConfigFactory.php) | Application defaults and auth without pinning the container |
| [Success](../../example/sdk/fixtures/record.json), [error](../../example/sdk/fixtures/error.json) | Synthetic local responses |

`run.php` keeps the usage sequence visible; `demo/` contains response preparation and
output helpers, separate from the SDK classes in `src/`. Object access and serialization
are shown separately: `describeRecord()` selects values for display, while `toArray()`
applies the DTO serialization rules to the whole graph.

`run.php` neither loads Laravel nor makes real HTTP calls. Checks execute this published
file, including after installation without dev dependencies. The three environments above
are covered by installation checks; Laravel additionally checks discovery, request-first DI,
overrides, publishing, config caching and two Application instances. The SDK source is shared
between repositories; its Laravel checks use the selected core revision.

## Use as a starting point <a id="section-5"></a>

Copy the classes you need into your SDK namespace and register PSR-4 in Composer. Replace fixtures with confirmed API responses. [Quickstart](https://github.com/apisutra/php/blob/master/docs/en/guides/quickstart.md) explains execution; [creating an SDK](https://github.com/apisutra/php/blob/master/docs/en/start/create-sdk.md) describes the complete expansion workflow. For real transport, follow [standalone setup](https://github.com/apisutra/php/blob/master/docs/en/guides/integration/standalone.md). To ship a Laravel provider, follow the [SDK author guide](https://github.com/apisutra/laravel/blob/master/docs/en/guides/sdk/laravel.md).
