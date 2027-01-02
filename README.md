# CommunicationFoundation Plugin

Platform-neutral communication content, outbound publishing and public account/post discovery contracts for BASE3.

## Outbound publishing (5.5)

There is one outbound publishing adapter contract, `ICommunicationPublisher`, which extends `IBase`. The runtime discovers implementations with the BASE3 classmap, and selects exactly one implementation by its declared account tag. There is no default publisher or global platform credential. The runtime owns account selection, source authorization, content construction, persistence, idempotency, and user/API entry points; the adapter owns provider transport and conversion.

### Content

`ICommunicationPost` and `ICommunicationPostMedia` remain the common content contracts, including for the existing public provider models. The existing model constructor arguments are unchanged; optional metadata is appended to both models, and mentions and additional labelled links are appended to `CommunicationPost`.

- Title, caption, canonical link, tags, ordered media and language are the existing content fields.
- `CommunicationLink` is a labelled HTTP(S) destination; `CommunicationMention` is an explicit native account reference with display label.
- `getMetadata()` returns content fields keyed by stable identifiers. Values can be strings, integers, floats, booleans, ordered lists of strings or ordered lists of positioned account references. Metadata never contains credentials or raw transport options.
- `PublishingCapabilities` declares supported media counts/types, links, mentions, alternative text and a list of `MetadataFieldDefinition` values. Field scope is post or media. Types are string, integer, number, boolean, select, multiselect, account_tags and account_list. The option labels, field labels and optional help are translation keys defined by the publisher and localized by the consuming editor. Unknown metadata is rejected. Required values and options are validated by the same definition used by consumers.
- Media source paths for outbound delivery are server-controlled, not client-supplied. The source layer is responsible for media authorization, resolution and temporary-file lifetime.
- Existing public discovery contracts continue to use their existing models/providers. No publication to a social network is implied by implementing a public discovery provider.

### Credentials and delivery

`IPublishingCredentials` identifies an ephemeral provider-specific credential object. Its implementation must not serialize or expose secrets. The XRM credential extractor is responsible for interpreting the account fields and obtaining plaintext for the provider. Encryption/decryption belongs to that source boundary; the adapter receives a typed credential object and has no XRM dependency.

`resolveTarget()` verifies a credential's remote destination read-only and returns a `PublishingTarget` consisting of platform, stable external ID and current display handle. The runtime records the target before sending a mutation. `CommunicationPublishRequest` carries only the prepared content and verified target. No credentials in the request or persistent log.

`publish()`, `getPost()` and `deletePost()` share a normalized `ICommunicationPublishResult`:

| Status | Meaning |
| --- | --- |
| succeeded | Remote operation confirmed, stable external post ID available |
| rejected | Operation definitively did not proceed or was explicitly rejected |
| unknown | Remote outcome could not be established; do not automatically repeat a mutation |

Results contain only external ID, optional URL, stable diagnostic code and HTTP status if available. A known existing post ID is retained in failure outcomes for read/delete. Raw provider responses are never part of the result. The application must persist confirmed IDs even if later inspection fails, and must not treat a timeout as proof of non-publication.

`AbstractCommunicationPublisher` implements common capability validation. Each adapter extends it and checks its own platform constraints before mutation. The old default/no-op publisher and the old publication request/result methods were intentionally removed. They were not used by an active publishing workflow. Deploy changes to old consumers in coordination rather than creating compatibility paths.

## Public publication providers (5.1)

ICommunicationAccountProvider and ICommunicationPostProvider are discovered through the normal BASE3 class map. Implementations extend the corresponding AbstractCommunication*Provider bases. They return complete public snapshots with stable IDs, no duplicated storage or authorization grant. ICommunicationAccount and ICommunicationPublishedPost add public identity, immutable publication timestamps, optional updates and explicit featured status to the existing ICommunicationPost content. A failed or partial enumeration must throw, not look like deletion. Existing outbound publisher contracts remain unchanged. No Foundation schema or runtime is introduced.

## Provider-backed public catalogs (5.2)

ICommunicationAccountProvider and ICommunicationPostProvider support direct
source-key lookup as well as complete enumeration. Extend the Abstract*
providers; their default lookup enumerates for small providers, while
large sources should override it. Provider failures throw, not return
false absence. ICommunicationAccount separates the stable ID,
preferredUsername and optional canonical profile URL.
ICommunicationPublishedPost separates the source post key, optional
shared content ID and canonical public URL. Appended model constructor
arguments are optional; existing demo providers inherit the lookup
methods and retain their previous IDs. Consumers are responsible for
reserving federation handles and tracking publication occurrences.

## Editorial relationship metadata (5.3)

ICommunicationPublishedPost::getRelatedAccountIds() supplies ordered,
distinct stable public account IDs excluding the author. The default model
accepts an optional appended array (empty by default). Consumers resolve
these IDs against their published identity registry. Existing providers
using the model require no changes; custom interface implementations must
implement the new method. The existing ICommunicationPost tag list remains
the provider-neutral source of social hashtag values.

## Public account metadata (5.4)

The existing ICommunicationAccountProvider adds getAccountMetadata(id).
CommunicationAccountMetadata is a read-only DTO with ordered public profile
hashtags and independently released related account IDs. Sources calculate
the metadata at their existing visibility boundary; consumers additionally
check target publication. AbstractCommunicationAccountProvider supplies a
valid null result for sources without profile metadata, including the demo.
Direct implementations of the interface must implement the new method.
No account model, registry, permission, storage or migration is added.

## Authorized publishing service (5.6)

The outbound publishing application contract is IPublishingService. It
provides listAccounts, prepare, publish, getPosts, refresh and delete.
A project implements IPublishingEntryProvider, IPublishingContentBuilder
and IPublishingCredentialExtractor. The runtime owns selection, operation
ordering, idempotency and the ledger; the platform adapter owns network
operation semantics. Discover the builders, extractors and publishers by
their existing BASE3 class map interfaces. New platform or source
implementations must provide unambiguous platform/account-tag or source
matching. There is no default publisher or credential extractor.

PublishingEntry is an authorized non-secret entry descriptor. PublishingDraft
is the canonical JSON projection of the existing CommunicationPost model,
including post/media metadata, mentions, links, ordered native media entry
references and editable caption/tag values. Neither local paths nor provider
credentials are accepted as draft fields. PreparedPublishingContent binds
the canonical model to server-resolved media and a deterministic cleanup
callback. The source builder validates current publication exclusions before
staging and immediately before the runtime dispatches the mutation.

The prepare operation returns the source/account revision and verified
remote target ID for explicit confirmation. A request ID is a client-created
32-character lowercase hexadecimal value chosen for one intended publication.
Retrying the same request ID and identical input retrieves the original
record, not another publication. A changed input requires a new intentional
request. The service must not run inside another database transaction.
IPublishingPostRepository is internal, not an exposed service.

## Publishing editor capabilities (5.7)

PublishingCapabilities declares optional positive code-point limits by field,
explicit language and per-media title support, and an informational combined
weighted text budget. Existing constructor defaults remain compatible. The
existing capability validator enforces declared individual limits without
truncation. Providers retain ownership of formatted total length, link and
tag rules, media validation and the remote API. No new transport operation.

## Publishing capabilities (5.8)

MetadataFieldDefinition may supply a typed initial value. PublishingCapabilities
applies these only to an editable proposal, preserving explicit source values
including false; submission validates explicit required metadata. A required
title and remote deletion support are declared separately. Existing adapters'
defaults remain unchanged. The consuming editor owns label/option translations;
provider definitions supply only the keys. History rows expose delete_supported
from the current adapter, without reading its credentials.

## Pull-based media delivery

`IPublishingMediaUrlProvider` lets a platform publisher synchronously supply an already authorized local staged file to a remote fetcher through an expiring HTTPS URL. The source owner grants and revokes temporary access; the platform creates its remote media container and waits for readiness within the callback. Final publication occurs after revocation. No URL is part of the content DTO or publication history.

The media URL provider accepts an optional MediaFoundation ImageEdit. The
source owner renders a private derivative and revokes and removes it before
returning. It never modifies or exposes the original as a fallback.

## Positioned account selections (5.11)

An account_tags field contains an ordered list of objects with exactly
username (string), x and y (finite numbers from 0 to 1, measured from the
left and top of the published image). An account_list field contains a list
of usernames. Provider definitions can specify maxItems and localized help;
the provider owns username syntax, duplicates, eligibility and limits.

A source builder may supply server-only PublishingDraft metadataChoices
in addition to the selected draft values. The prepare result exposes these
choices separately as metadata_choices. Keys are post[field] and
media[index][field]; each list item has a value and optional group
translation key. Only selected values are submitted and stored in content.
The source builder must enforce authorization and current membership of
source-derived choices; the provider validates the selected payload.

The existing IPublishingContentBuilder::assertPublishable method now takes
the confirmed PublishingDraft as its fourth argument. Implementations must
update the signature and recheck selections before staging and when called
after the runtime's ledger claim. No new transport operation or data store.
Update PublishingRuntime and any installed source builder together.
