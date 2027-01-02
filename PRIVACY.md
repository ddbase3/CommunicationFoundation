# Privacy

CommunicationFoundation defines platform-neutral communication contracts and immutable content/value models. It does not persist, transmit, authorize, log or discover personal data on its own. Consumers and providers are responsible for selecting public content, authorization of private source access, data minimization, retention, withdrawal, recipient/transfer assessment and secure storage. Public account/post provider contracts are specifically for content intended for public publication. No separate credential store, data directory or external service is introduced by this Foundation.

## Public provider identity metadata (5.2)

The additional contracts expose optional public canonical URLs, suggested
public usernames and shared content identifiers. Their defaults preserve
existing source IDs. They neither store data nor initiate network activity.
Source implementations remain responsible for explicit publication
authorization; consumers own external recipient and publication retention.

The 5.3 publication envelope adds optional public related account IDs for
mentions. These are source identifiers, not credentials or private entity
references. They must be authorized for public release by the source and
resolved against the consumer's published identity registry. No storage or
recipient change in the Foundation itself.

## Account metadata (5.4)

The provider can expose public editorial hashtags and released relationship
IDs for a public account. Native tags, private relations and nonpublic
identities must not be returned. Read-only metadata calculation does not
persist data or create new recipients; consuming federation plugins control
their existing publication and withdrawal processes.

## Outbound publishing contracts (5.5)

Content can include public captions, references to accounts, links, images and
typed post/media metadata. Only content explicitly selected and authorized for
external release may be transmitted. The Foundation has no network or data
storage. Provider credentials are ephemeral and must not be serialized,
persisted in post content, or included in diagnostic results. The owner of
the publishing runtime must determine access, retention, withdrawal, and
handling of dependencies on source records and the external post.

## Authorized publishing application contracts (5.6)

The application service contract moves only authorized entry descriptors,
explicitly selected content, stable target references and sanitized history
projections. The draft identifies media by native entry ID plus editable
fields; it cannot instruct the server to read a local path. Provider
credentials are extracted on the server from the owning account and never
accepted as content fields. The Foundation owns no data storage, recipient
or retention schedule; the runtime and project source implementation do.

Declared text limits introduce no new credentials, storage or external data transfer.

Typed proposal defaults and deletion capability flags are non-secret content
and operation metadata. Explicitly confirmed content metadata remains in the
existing publication ledger; unsupported external deletion is rejected before
dispatch. No new data store, retention policy or recipient is introduced.

The optional pull-media contract passes an opaque temporary HTTPS URL to a remote processor. The implementation must restrict access to the authorized prepared file and revoke it before returning; URL generation, TTL, retention and logging are the source owner’s responsibility. The Foundation does not serve or store media.

The media URL provider accepts an optional MediaFoundation ImageEdit. The
source owner renders a private derivative and revokes and removes it before
returning. It never modifies or exposes the original as a fallback.

Positioned account references may contain another person's public username
and normalized image coordinates. Editor choices are authorized proposals,
separate from confirmed content. The Foundation performs structural checks
only and neither sends nor stores these values. The source and runtime must
restrict choice disclosure and retention to the existing publication purpose.
